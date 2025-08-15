@component('mail::message')
# Introduction

The body of your message.

{{ url('emailverification/'.$log->token) }} <br>

Thanks,<br>
{{ config('app.name') }}
@endcomponent
