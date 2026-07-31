import { Renderer, Program, Mesh, Triangle, Color } from 'ogl';

var vertexShader = "\
attribute vec2 position;\
attribute vec2 uv;\
varying vec2 vUv;\
void main() {\
  vUv = uv;\
  gl_Position = vec4(position, 0.0, 1.0);\
}\
";

var fragmentShader = "\
precision highp float;\
\
uniform float iTime;\
uniform vec3 iResolution;\
uniform vec3 uColor;\
uniform float uAmplitude;\
uniform float uDistance;\
uniform vec2 uMouse;\
\
#define PI 3.1415926538\
\
const int u_line_count = 40;\
const float u_line_width = 7.0;\
const float u_line_blur = 10.0;\
\
float Perlin2D(vec2 P) {\
    vec2 Pi = floor(P);\
    vec4 Pf_Pfmin1 = P.xyxy - vec4(Pi, Pi + 1.0);\
    vec4 Pt = vec4(Pi.xy, Pi.xy + 1.0);\
    Pt = Pt - floor(Pt * (1.0 / 71.0)) * 71.0;\
    Pt += vec2(26.0, 161.0).xyxy;\
    Pt *= Pt;\
    Pt = Pt.xzxz * Pt.yyww;\
    vec4 hash_x = fract(Pt * (1.0 / 951.135664));\
    vec4 hash_y = fract(Pt * (1.0 / 642.949883));\
    vec4 grad_x = hash_x - 0.49999;\
    vec4 grad_y = hash_y - 0.49999;\
    vec4 grad_results = inversesqrt(grad_x * grad_x + grad_y * grad_y)\
        * (grad_x * Pf_Pfmin1.xzxz + grad_y * Pf_Pfmin1.yyww);\
    grad_results *= 1.4142135623730950;\
    vec2 blend = Pf_Pfmin1.xy * Pf_Pfmin1.xy * Pf_Pfmin1.xy\
               * (Pf_Pfmin1.xy * (Pf_Pfmin1.xy * 6.0 - 15.0) + 10.0);\
    vec4 blend2 = vec4(blend, vec2(1.0 - blend));\
    return dot(grad_results, blend2.zxzx * blend2.wwyy);\
}\
\
float pixel(float count, vec2 resolution) {\
    return (1.0 / max(resolution.x, resolution.y)) * count;\
}\
\
float lineFn(vec2 st, float width, float perc, float offset, vec2 mouse, float time, float amplitude, float distance) {\
    float split_offset = (perc * 0.4);\
    float split_point = 0.1 + split_offset;\
\
    float amplitude_normal = smoothstep(split_point, 0.7, st.x);\
    float amplitude_strength = 0.5;\
    float finalAmplitude = amplitude_normal * amplitude_strength\
                           * amplitude * (1.0 + (mouse.y - 0.5) * 0.2);\
\
    float time_scaled = time / 10.0 + (mouse.x - 0.5) * 1.0;\
    float blur = smoothstep(split_point, split_point + 0.05, st.x) * perc;\
\
    float xnoise = mix(\
        Perlin2D(vec2(time_scaled, st.x + perc) * 2.5),\
        Perlin2D(vec2(time_scaled, st.x + time_scaled) * 3.5) / 1.5,\
        st.x * 0.3\
    );\
\
    float y = 0.5 + (perc - 0.5) * distance + xnoise / 2.0 * finalAmplitude;\
\
    float line_start = smoothstep(\
        y + (width / 2.0) + (u_line_blur * pixel(1.0, iResolution.xy) * blur),\
        y,\
        st.y\
    );\
\
    float line_end = smoothstep(\
        y,\
        y - (width / 2.0) - (u_line_blur * pixel(1.0, iResolution.xy) * blur),\
        st.y\
    );\
\
    return clamp(\
        (line_start - line_end) * (1.0 - smoothstep(0.0, 1.0, pow(perc, 0.3))),\
        0.0,\
        1.0\
    );\
}\
\
void mainImage(out vec4 fragColor, in vec2 fragCoord) {\
    vec2 uv = fragCoord / iResolution.xy;\
\
    float line_strength = 1.0;\
    for (int i = 0; i < u_line_count; i++) {\
        float p = float(i) / float(u_line_count);\
        line_strength *= (1.0 - lineFn(\
            uv,\
            u_line_width * pixel(1.0, iResolution.xy) * (1.0 - p),\
            p,\
            (PI * 1.0) * p,\
            uMouse,\
            iTime,\
            uAmplitude,\
            uDistance\
        ));\
    }\
\
    float colorVal = 1.0 - line_strength;\
    fragColor = vec4(uColor * colorVal, colorVal);\
}\
\
void main() {\
    mainImage(gl_FragColor, gl_FragCoord.xy);\
}\
";

function parseColor(value) {
  if (typeof value !== 'string') return [1, 1, 1];
  var parts = value.split(',').map(Number);
  if (parts.length !== 3) return [1, 1, 1];
  if (parts.some(function (n) { return !isFinite(n); })) return [1, 1, 1];
  return [
    Math.max(0, Math.min(1, parts[0])),
    Math.max(0, Math.min(1, parts[1])),
    Math.max(0, Math.min(1, parts[2])),
  ];
}

function parseFloatSafe(value, fallback, minVal, maxVal) {
  var n = parseFloat(value);
  if (!isFinite(n)) return fallback;
  if (minVal !== undefined && maxVal !== undefined) {
    return Math.max(minVal, Math.min(maxVal, n));
  }
  return n;
}

function parseBool(value) {
  return value === 'true';
}

function getQualityDprLimit(quality) {
  if (quality === 'high') return 2;
  if (quality === 'low') return 1;
  if (quality === 'medium') return 1.25;
  return 1.5;
}

function getMaxRenderDimension(quality, width) {
  if (quality === 'high') return 2560;
  if (quality === 'low') return 1024;
  if (quality === 'medium') return 1280;
  if (width <= 480) return 1024;
  if (width <= 768) return 1280;
  return 1920;
}

function isReducedMotion() {
  return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function initThreadsBackgrounds() {
  var containers = document.querySelectorAll('[data-threads-background]');
  var cleanups = [];

  containers.forEach(function (container) {
    if (container.hasAttribute('data-threads-initialized')) return;
    container.setAttribute('data-threads-initialized', 'true');

    try {
      var cleanup = createThreadsBackground(container);
      if (typeof cleanup === 'function') {
        cleanups.push(cleanup);
      }
    } catch (e) {
      console.warn('Threads background init failed:', e);
      container.removeAttribute('data-threads-initialized');
      handleFallback(container);
    }
  });

  return function () {
    cleanups.forEach(function (fn) { fn(); });
    cleanups.length = 0;
  };
}

function handleFallback(container) {
  container.classList.add('gym-threads-background--fallback');
}

function createThreadsBackground(container) {
  var color = parseColor(container.getAttribute('data-color') || undefined);
  var amplitude = parseFloatSafe(container.getAttribute('data-amplitude'), 1, 0, 2);
  var distance = parseFloatSafe(container.getAttribute('data-distance'), 0, 0, 1);
  var enableMouse = parseBool(container.getAttribute('data-mouse') || 'false');
  var quality = container.getAttribute('data-quality') || 'auto';

  var canvas = document.createElement('canvas');
  canvas.setAttribute('aria-hidden', 'true');
  container.appendChild(canvas);

  var glContext = null;
  var renderer = null;
  var geometry = null;
  var program = null;
  var mesh = null;
  var frameId = null;
  var isIntersecting = false;
  var isDocumentVisible = !document.hidden;
  var contextAvailable = true;
  var destroyed = false;
  var lastWidth = 0;
  var lastHeight = 0;

  var isFullPage = container.classList.contains('gym-homepage__threads');
  var matchMediaListener = null;

  function shouldRender() {
    return (
      isIntersecting &&
      isDocumentVisible &&
      contextAvailable &&
      !destroyed &&
      !isReducedMotion()
    );
  }

  function renderFrame(time) {
    frameId = null;
    if (!shouldRender() || !program) {
      return;
    }
    try {
      program.uniforms.iTime.value = time * 0.001;
      renderer.render({ scene: mesh });
    } catch (e) {
      contextAvailable = false;
      return;
    }
    frameId = requestAnimationFrame(renderFrame);
  }

  function startRendering() {
    if (frameId !== null || !shouldRender() || !program) return;
    frameId = requestAnimationFrame(renderFrame);
  }

  function stopRendering() {
    if (frameId !== null) {
      cancelAnimationFrame(frameId);
      frameId = null;
    }
  }

  function renderOneFrame() {
    if (!program || !renderer) return;
    try {
      renderer.render({ scene: mesh });
    } catch (e) {
      contextAvailable = false;
    }
  }

  function updateRenderState() {
    if (shouldRender()) {
      startRendering();
    } else {
      stopRendering();
    }
  }

  if (typeof WebGLRenderingContext === 'undefined') {
    handleFallback(container);
    return function () {};
  }

  try {
    renderer = new Renderer({
      canvas: canvas,
      alpha: true,
      antialias: false,
      depth: false,
      stencil: false,
      premultipliedAlpha: true,
    });
    glContext = renderer.gl;
    if (!glContext) throw new Error('WebGL context creation failed');
  } catch (e) {
    handleFallback(container);
    return function () {};
  }

  var reduced = isReducedMotion();

  glContext.clearColor(0, 0, 0, 0);
  glContext.enable(glContext.BLEND);
  glContext.blendFunc(glContext.SRC_ALPHA, glContext.ONE_MINUS_SRC_ALPHA);

  geometry = new Triangle(glContext);

  var colorObj = new Color(color);

  program = new Program(glContext, {
    vertex: vertexShader,
    fragment: fragmentShader,
    uniforms: {
      iTime: { value: 0 },
      iResolution: { value: new Color(1, 1, 1) },
      uColor: { value: colorObj },
      uAmplitude: { value: amplitude },
      uDistance: { value: distance },
      uMouse: { value: new Float32Array([0.5, 0.5]) },
    },
  });

  mesh = new Mesh(glContext, { geometry: geometry, program: program });

  function resize() {
    if (destroyed) return;
    var w = isFullPage ? window.innerWidth : container.clientWidth;
    var h = isFullPage ? window.innerHeight : container.clientHeight;
    if (w === 0 || h === 0) return;
    if (w === lastWidth && h === lastHeight) return;
    lastWidth = w;
    lastHeight = h;

    var baseDpr = Math.min(window.devicePixelRatio || 1, getQualityDprLimit(quality));
    var longestSide = Math.max(w, h) * baseDpr;
    var maxDim = getMaxRenderDimension(quality, w);
    var dpr = longestSide > maxDim ? (baseDpr * maxDim) / longestSide : baseDpr;

    renderer.dpr = dpr;
    renderer.setSize(w, h);

    program.uniforms.iResolution.value.r = glContext.canvas.width;
    program.uniforms.iResolution.value.g = glContext.canvas.height;
    program.uniforms.iResolution.value.b = glContext.canvas.width / glContext.canvas.height;
  }

  resize();

  if (reduced) {
    renderOneFrame();
  } else {
    startRendering();
  }

  function onWindowResize() {
    resize();
  }

  var resizeObserver = new ResizeObserver(function () {
    resize();
  });
  resizeObserver.observe(isFullPage ? document.documentElement : container);

  if (isFullPage) {
    window.addEventListener('resize', onWindowResize);
  }

  var intersectionObserver;
  if (isFullPage) {
    var homepageRoot = document.querySelector('[data-homepage-root]');
    if (homepageRoot) {
      intersectionObserver = new IntersectionObserver(
        function () {
          isIntersecting = true;
          updateRenderState();
        },
        { threshold: 0 }
      );
      intersectionObserver.observe(homepageRoot);
    }
    isIntersecting = true;
    updateRenderState();
  } else {
    intersectionObserver = new IntersectionObserver(
      function (entries) {
        isIntersecting = entries[0].isIntersecting;
        updateRenderState();
      },
      { threshold: 0 }
    );
    intersectionObserver.observe(container);
  }

  function onVisibilityChange() {
    isDocumentVisible = !document.hidden;
    updateRenderState();
  }
  document.addEventListener('visibilitychange', onVisibilityChange);

  if (enableMouse) {
    if (window.matchMedia('(pointer: coarse)').matches) {
      enableMouse = false;
    }
  }

  var currentMouse = [0.5, 0.5];

  if (!enableMouse) {
    program.uniforms.uMouse.value[0] = 0.5;
    program.uniforms.uMouse.value[1] = 0.5;
  }

  function onContextLost(e) {
    e.preventDefault();
    contextAvailable = false;
    stopRendering();
  }

  function onContextRestored() {
    contextAvailable = true;
    updateRenderState();
  }

  canvas.addEventListener('webglcontextlost', onContextLost, false);
  canvas.addEventListener('webglcontextrestored', onContextRestored, false);

  return function cleanup() {
    destroyed = true;
    stopRendering();
    resizeObserver.disconnect();
    if (intersectionObserver) intersectionObserver.disconnect();
    document.removeEventListener('visibilitychange', onVisibilityChange);
    canvas.removeEventListener('webglcontextlost', onContextLost, false);
    canvas.removeEventListener('webglcontextrestored', onContextRestored, false);
    if (isFullPage) {
      window.removeEventListener('resize', onWindowResize);
    }

    if (matchMediaListener) {
      matchMediaListener();
    }

    if (container.contains(canvas)) {
      container.removeChild(canvas);
    }
    container.removeAttribute('data-threads-initialized');

    try {
      var ext = glContext.getExtension('WEBGL_lose_context');
      if (ext) ext.loseContext();
    } catch (e) {}

    renderer = null;
    program = null;
    mesh = null;
    geometry = null;
    glContext = null;
  };
}
