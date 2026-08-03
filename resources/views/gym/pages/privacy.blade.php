@extends('gym.layouts.app')

@section('title', 'حریم خصوصی')

@section('meta')
<meta name="description" content="سیاست حریم خصوصی و نحوه جمع‌آوری و استفاده از اطلاعات در باشگاه قدرت">
@endsection

@section('content')
@include('gym.pages.partials.legal', [
    'page' => $page,
    'badge' => 'حریم خصوصی',
    'titleMain' => 'حریم',
    'titleAccent' => 'خصوصی',
    'subtitle' => 'سیاست حریم خصوصی باشگاه قدرت؛ اطلاعات شما نزد ما در امان است.',
    'emptyTitle' => 'محتوای این صفحه هنوز از بخش مدیریت ثبت نشده است.',
    'emptyBody' => 'به‌محض ثبت محتوا از بخش مدیریت، این صفحه به‌روزرسانی خواهد شد.',
])
@endsection

@section('footer')
    <x-public.footer variant="minimal" />
@endsection
