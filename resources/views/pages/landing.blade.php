@extends('layouts.marketing')
@section('content')
    <x-marketing.hero />
    <x-marketing.problems />
    <x-marketing.capabilities />
    <x-marketing.how-it-works />
    <x-marketing.preview />
    <x-marketing.benefits />
    <x-marketing.industries />
    <x-marketing.integrations />
    <x-marketing.languages />
    <x-marketing.implementation />
    <x-marketing.security />
    <x-marketing.faq />
    <x-marketing.final-cta />
    <x-marketing.contact-form :submission-token="$submissionToken" />
@endsection
