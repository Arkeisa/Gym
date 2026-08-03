@extends('gym.layouts.app')

@section('title', 'قوانین و مقررات')

@section('meta')
<meta name="description" content="قوانین و مقررات استفاده از خدمات باشگاه قدرت">
@endsection

@section('content')
@include('gym.pages.partials.legal', [
    'page' => $page,
    'badge' => 'قوانین باشگاه',
    'titleMain' => 'قوانین و',
    'titleAccent' => 'مقررات',
    'subtitle' => 'پیش از استفاده از خدمات، قوانین و مقررات باشگاه قدرت را به‌دقت مطالعه کنید.',
    'emptyTitle' => 'محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.',
    'emptyBody' => 'به‌محض ثبت محتوا از بخش مدیریت، این صفحه به‌روزرسانی خواهد شد.',
])
@endsection

@section('footer')
    <x-public.footer variant="minimal" />
@endsection
