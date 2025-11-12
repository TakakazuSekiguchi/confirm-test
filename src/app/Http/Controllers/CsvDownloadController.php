<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvDownloadController extends Controller
{
    public function downloadCsv(Request $request){
        // ローカルスコープを利用して検索条件を反映
        // $users = Contact::keywordSearch(
        //     $request->keyword,
        //     $request->gender,
        //     $request->date
        // )->get();

        $users = Contact::all();
        $csvHeader = [
            'id', 'category_id', 'first_name', 'last_name',
            'gender', 'email', 'tel', 'address', 'building',
            'detail', 'created_at', 'updated_at'
        ];

        $csvData = $users->toArray();

        $response = new StreamedResponse(function () use ($csvHeader, $csvData) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $csvHeader);

            foreach ($csvData as $row) {
                mb_convert_variables('SJIS-win', 'UTF-8', $row);
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contact.csv"',
        ]);

        return $response;
    }
}
