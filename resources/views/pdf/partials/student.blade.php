{{-- Student and certificate facts, shared by the exam and interview reports. --}}
<div class="card">
    <h1 style="font-size: 20px; margin: 0 0 14px">{{ $certificate->student->full_name }}</h1>
    <table class="facts">
      <tr>
        <td style="width: 50%"><div class="label">Course</div><div class="value">{{ $certificate->course->title }}</div></td>
        <td><div class="label">Cycle no.</div><div class="value">{{ $certificate->cycle_number }}</div></td>
        <td><div class="label">Certificate ID</div><div class="value">{{ $certificate->code }}</div></td>
      </tr>
    </table>
  </div>
