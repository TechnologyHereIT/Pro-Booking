@extends('layouts.admin')

@section('title', __('calendar_page'))
@section('header-title', __('calendar_page'))

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            direction: 'rtl',
            locale: 'ar',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: {!! json_encode($bookings) !!},
            eventClick: function(info) {
                if (info.event.url) {
                    window.open(info.event.url);
                    return false;
                }
            }
        });
        calendar.render();
    });
</script>
<style>
    .fc .fc-toolbar-title { font-size: 1.25rem; font-weight: bold; }
    .fc .fc-button-primary { background-color: var(--primary); border-color: var(--primary); }
</style>
@endpush

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
    <div id='calendar'></div>
</div>
@endsection