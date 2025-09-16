<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class MahasiswaController extends Controller
{


    private function getData()
    {
        $response = Http::get("https://ogienurdiana.com/career/ecc694ce4e7f6e45a5a7912cde9fe131");

        $json = $response->json();

        $rows = explode("\n", trim($json['DATA']));

        $header = str_getcsv(array_shift($rows), '|');

        $data = array_map(function ($row) use ($header) {
            $fields = str_getcsv($row, '|');
            return array_combine($header, $fields);
        }, $rows);

        return $data;
    }

    public function index()
    {

        $data = $this->getData();
        return view('mahasiswa', compact('data'));
    }


    public function searchByNama(Request $request)
    {

        $keyword = strtolower($request->query('nama', ''));
        $data = $this->getData();

        $result = array_filter($data, function ($row) use ($keyword) {
            return strpos(strtolower($row['NAMA']), $keyword) !== false;
        });

        return view('mahasiswa', ['data' => array_values($result)]);
    }

    public function searchByNim(Request $request)
    {
        $keyword = $request->query('nim', '');
        $data = $this->getData();

        $result = array_filter($data, function ($row) use ($keyword) {
            return strpos($row['NIM'], $keyword) !== false;
        });

        return view('mahasiswa', ['data' => array_values($result)]);
    }

    public function searchByYmd(Request $request)
    {
        $keyword = $request->query('ymd', '');
        $data = $this->getData();

        // ubah keyword dari YYYY-MM-DD ke YYYYMMDD
        $keyword = str_replace('-', '', $keyword);

        $result = array_filter($data, function ($row) use ($keyword) {
            return strpos($row['YMD'], $keyword) !== false;
        });

        return view('mahasiswa', ['data' => array_values($result)]);
    }
}
