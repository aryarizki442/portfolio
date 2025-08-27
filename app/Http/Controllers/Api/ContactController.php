<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactNotificationMail;
use App\Mail\ContactReplyMail;
use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $query = Contact::query();

    if ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('company', 'like', "%{$search}%");
    }

    $contacts = $query->paginate(5);

    return response()->json([
        'message' => 'Daftar kontak berhasil diambil',
        'data' => $contacts
    ]);
}


    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'Silahkan isi nama terlebih dahulu.',
            'name.string'   => 'Nama harus berupa teks.',
            'name.max'      => 'Nama tidak boleh lebih dari 255 karakter.',

            'email.required' => 'Silahkan isi email terlebih dahulu.',
            'email.email'    => 'Format email tidak valid, gunakan tanda \'@\' (contoh: nama@email.com).',
            'email.unique'   => 'Email ini sudah terdaftar, gunakan email lain.',

            'phone.required' => 'Silahkan isi nomor telepon terlebih dahulu.',
            'phone.string'   => 'Nomor telepon harus berupa teks/angka.',
            'phone.min'      => 'Nomor telepon minimal harus 10 digit.',
            'phone.max'      => 'Nomor telepon maksimal hanya 15 digit.',

            'company.string'   => 'Nama perusahaan harus berupa teks.',
            'company.max'      => 'Nama perusahaan tidak boleh lebih dari 255 karakter.',

            'subject.required' => 'Silahkan isi subject terlebih dahulu.',
            'subject.string'   => 'Subject harus berupa teks.',
            'subject.max'      => 'Subject tidak boleh lebih dari 255 karakter.',
        ];

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'required|string|min:10|max:15',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $contact = Contact::create($validator->validated());

        Mail::to('aryarizki442@gmail.com')->send(new ContactNotificationMail($contact));
        Mail::to($contact->email)->send(new ContactReplyMail($contact));

        return response()->json([
            'message' => 'Kontak berhasil ditambahkan',
            'data' => $contact
        ], 201);
    }

    public function show($id)
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return response()->json(['message' => 'Kontak tidak ditemukan'], 404);
        }
        return response()->json([
            'message' => 'Detail kontak berhasil diambil',
            'data' => $contact
        ]);
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return response()->json(['message' => 'Kontak tidak ditemukan'], 404);
        }

        $messages = [
            'name.required' => 'Silahkan isi nama terlebih dahulu.',
            'name.string'   => 'Nama harus berupa teks.',
            'name.max'      => 'Nama tidak boleh lebih dari 255 karakter.',

            'email.required' => 'Silahkan isi email terlebih dahulu.',
            'email.email'    => 'Format email tidak valid, gunakan tanda \'@\' (contoh: nama@email.com).',
            'email.unique'   => 'Email ini sudah terdaftar, gunakan email lain.',

            'phone.required' => 'Silahkan isi nomor telepon terlebih dahulu.',
            'phone.string'   => 'Nomor telepon harus berupa teks/angka.',
            'phone.min'      => 'Nomor telepon minimal harus 10 digit.',
            'phone.max'      => 'Nomor telepon maksimal hanya 15 digit.',

            'company.string'   => 'Nama perusahaan harus berupa teks.',
            'company.max'      => 'Nama perusahaan tidak boleh lebih dari 255 karakter.',

            'subject.required' => 'Silahkan isi subject terlebih dahulu.',
            'subject.string'   => 'Subject harus berupa teks.',
            'subject.max'      => 'Subject tidak boleh lebih dari 255 karakter.',
        ];

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes','required','email', Rule::unique('contacts')->ignore($contact->id)],
            'phone' => 'sometimes|required|string|min:10|max:15',
            'company' => 'nullable|string|max:255',
            'subject' => 'sometimes|required|string|max:255',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $contact->update($validator->validated());

        return response()->json([
            'message' => 'Kontak berhasil diperbarui',
            'data' => $contact
        ]);
    }

    public function destroy($id)
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return response()->json(['message' => 'Kontak tidak ditemukan'], 404);
        }

        $contact->delete();

        return response()->json(['message' => 'Kontak berhasil dihapus']);
    }
    public function viewContact()
    {
        $contacts = Contact::latest()->get();

        return view('backend.contacts.index', compact('contacts'));
    }


}
