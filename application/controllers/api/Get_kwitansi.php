<?php

class get_kwitansi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // API UNTUK GET KWITANSI KPS REIMBUST
    public function kps()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('kps_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }

    public function pu()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('pu_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }

    public function sw()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('sw_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }
    public function swi()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('swi_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }

    public function qbg()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('qbg_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }

    public function bmn()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('bmn_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }

    public function ctz()
    {
        // 1. CORS: Batasi website tertentu (Ganti dengan domain website yang diizinkan)
        $allowed_origins = ['https://mediumseagreen-okapi-725248.hostingersite.com', 'http://localhost:8000']; 
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';

        if (!empty($origin) && in_array($origin, $allowed_origins)) {
            header("Access-Control-Allow-Origin: " . $origin);
        } else {
            header("Access-Control-Allow-Origin: " . $allowed_origins[0]);
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-API-Token");
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        // 2. Token Authentication
        $headers = $this->input->request_headers();
        $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');
        $api_token = isset($headers['X-Api-Token']) ? $headers['X-Api-Token'] : (isset($headers['x-api-token']) ? $headers['x-api-token'] : '');

        $token = '';
        if (!empty($auth_header) && preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            $token = $matches[1];
        } elseif (!empty($api_token)) {
            $token = $api_token;
        } else {
            $token = $this->input->get('token') ?? $this->input->post('token') ?? '';
        }

        // Definisikan secret token yang valid (bisa disesuaikan)
        $valid_token = '98w7$%O(W*&ERVWC*35neCA&*S'; 

        if (empty($token) || $token !== $valid_token) {
            header("HTTP/1.1 401 Unauthorized");
            echo json_encode([
                "status" => false,
                "message" => "Unauthorized: Invalid or missing API token"
            ]);
            return;
        }

        // 3. Support GET, POST, or JSON input
        $input = json_decode(file_get_contents("php://input"), true);
        $id = $this->input->get('id') ?? $this->input->post('id') ?? ($input['id'] ?? null);
        $reimbust_id = $this->input->get('reimbust_id') ?? $this->input->post('reimbust_id') ?? ($input['reimbust_id'] ?? null);

        if ($id) {
            $this->db->where('reimbust_id', $id);
        }
        if ($reimbust_id) {
            $this->db->where('reimbust_id', $reimbust_id);
        }

        $this->db->select('kwitansi');
        $this->db->where('kwitansi IS NOT NULL', null, false);
        $this->db->where('kwitansi !=', '');
        $result = $this->db->get('ctz_reimbust_detail')->result();

        $kwitansi = [];
        foreach ($result as $row) {
            $row_data = (array) $row;
            $row_data['kwitansi_url'] = !empty($row->kwitansi) ? base_url('assets/backend/document/reimbust/kwitansi/kwitansi_kps/' . $row->kwitansi) : null;
            $kwitansi[] = $row_data;
        }

        if (!empty($kwitansi)) {
            echo json_encode([
                "status" => true,
                "message" => "Data kwitansi KPS Reimbust berhasil diambil",
                "data" => $kwitansi
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Data kwitansi KPS Reimbust tidak ditemukan",
                "data" => []
            ]);
        }
    }
}
