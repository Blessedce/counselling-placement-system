<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CvDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CvDocumentController extends Controller
{
    /**
     * Display the student's CV documents.
     */
    public function index()
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403);

        $cvDocuments = $studentProfile->cvDocuments()
            ->latest('uploaded_at')
            ->paginate(10);

        return view('student.cvs.index', compact('cvDocuments'));
    }

    /**
     * Upload a new CV and make it the current CV.
     */
    public function store(Request $request)
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless($studentProfile, 403);

        $validated = $request->validate([
            'cv' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:5120',
            ],
        ]);

        $file = $validated['cv'];

        $extension = strtolower($file->getClientOriginalExtension());

        $storedFilename = Str::uuid() . '.' . $extension;

        $filePath = $file->storeAs(
            'cvs',
            $storedFilename,
            'private'
        );

        try {
            DB::transaction(function () use (
                $studentProfile,
                $file,
                $storedFilename,
                $filePath
            ) {
                // Previous CVs remain stored for application history.
                $studentProfile->cvDocuments()
                    ->where('is_current', true)
                    ->update([
                        'is_current' => false,
                        'status' => 'replaced',
                    ]);

                CvDocument::create([
                    'student_profile_id' => $studentProfile->id,
                    'uploaded_by' => auth()->id(),
                    'original_filename' => basename(
                        $file->getClientOriginalName()
                    ),
                    'stored_filename' => $storedFilename,
                    'file_path' => $filePath,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'is_current' => true,
                    'status' => 'current',
                    'uploaded_at' => now(),
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('private')->delete($filePath);

            throw $exception;
        }

        return redirect()
            ->route('student.cvs.index')
            ->with('success', 'Your CV has been uploaded successfully.');
    }

    /**
     * Download a CV belonging to the authenticated student.
     */
    public function download(CvDocument $cvDocument)
    {
        $studentProfile = auth()->user()->studentProfile;

        abort_unless(
            $studentProfile &&
            $cvDocument->student_profile_id === $studentProfile->id,
            404
        );

        abort_unless(
            Storage::disk('private')->exists($cvDocument->file_path),
            404,
            'CV file not found.'
        );

        return Storage::disk('private')->download(
            $cvDocument->file_path,
            $cvDocument->original_filename
        );
    }
}
