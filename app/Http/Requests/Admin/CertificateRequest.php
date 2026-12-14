<?php

namespace App\Http\Requests\Admin;

use App\Enums\InterviewGrade;
use App\Rules\YoutubeUrl;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CertificateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Normalize the certificate code before the unique check runs.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => Str::upper(trim((string) $this->input('code'))),
            'is_revoked' => $this->boolean('is_revoked'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $percentage = ['nullable', 'integer', 'between:0,100'];

        return [
            'code' => ['required', 'string', 'max:32', 'regex:/^[A-Z0-9-]+$/', Rule::unique('certificates')->ignore($this->route('certificate'))],
            'student_id' => ['required', 'integer', Rule::exists('students', 'id')],
            'course_id' => ['required', 'integer', Rule::exists('courses', 'id')],
            'cycle_number' => ['required', 'integer', 'between:1,65535'],
            'issued_on' => ['required', 'date'],
            'is_revoked' => ['boolean'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'mid_exam_report_file' => ['nullable', 'file', 'mimes:pdf,txt', 'max:20480'],
            'final_exam_report_file' => ['nullable', 'file', 'mimes:pdf,txt', 'max:20480'],
            'interview_report_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],

            'report.attendance' => $percentage,
            'report.lab_assignments' => $percentage,
            'report.case_study_assignments' => $percentage,
            'report.mid_exam' => $percentage,
            'report.final_exam' => $percentage,
            'report.interview_grade' => ['nullable', Rule::enum(InterviewGrade::class)],
            'report.interview_score' => $percentage,
            'report.interview_note' => ['nullable', 'string', 'max:2000'],
            'report.interviewer_name' => ['nullable', 'string', 'max:255'],
            'report.interviewer_title' => ['nullable', 'string', 'max:255'],
            'report.interview_video_url' => ['nullable', 'string', 'max:255', new YoutubeUrl],
            'interview_poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.regex' => 'The certificate code may only contain letters, numbers and dashes.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'report.interview_video_url' => 'YouTube link',
        ];
    }
}
