{{-- Mid / final exam report, built from the plain-text report exported by the exam system. --}}
@extends('pdf.layout')

@section('content')
  @include('pdf.partials.student')

  @foreach ($sections as $section)
    <div style="margin-bottom: 18px">
      @if ($section['heading'])
        <h2 style="font-size: 14px; margin-bottom: 10px; page-break-after: avoid">{{ $section['heading'] }}</h2>
      @endif

      @foreach ($section['blocks'] as $lines)
        <div class="block">
          @foreach ($lines as $line)
            <div @class([
              'question' => preg_match('/^(Q?\d+\.|TOTAL|PERCENTAGE)/', $line),
              'line' => ! preg_match('/^(Q?\d+\.|TOTAL|PERCENTAGE)/', $line),
              'wrong' => preg_match('/^Your answer\s*:/', $line),
              'right' => preg_match('/^Correct answer\s*:/', $line),
            ])>{{ preg_replace('/\s{2,}/', ' ', $line) }}</div>
          @endforeach
        </div>
      @endforeach
    </div>
  @endforeach
@endsection
