<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Data Mahasiswa Controller
*| --------------------------------------------------------------------------
*| Data Mahasiswa site
*|
*/
class Data_mahasiswa extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_data_mahasiswa');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Data Mahasiswas
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('data_mahasiswa_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['data_mahasiswas'] = $this->model_data_mahasiswa->get($filter, $field, $this->limit_page, $offset);
		$this->data['data_mahasiswa_counts'] = $this->model_data_mahasiswa->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/data_mahasiswa/index/',
			'total_rows'   => $this->model_data_mahasiswa->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Data Visi Misi Mahasiswa List');
		$this->render('backend/standart/administrator/data_mahasiswa/data_mahasiswa_list', $this->data);
	}
	
	/**
	* Add new data_mahasiswas
	*
	*/
	public function add()
	{
		$this->is_allowed('data_mahasiswa_add');

		$this->template->title('Data Visi Misi Mahasiswa New');
		$this->render('backend/standart/administrator/data_mahasiswa/data_mahasiswa_add', $this->data);
	}

	/**
	* Add New Data Mahasiswas
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('data_mahasiswa_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('nama_mahasiswa', 'Nama Mahasiswa', 'trim|required');
		$this->form_validation->set_rules('program_studi', 'Program Studi', 'trim|required');
		$this->form_validation->set_rules('angkatan_mahasiswa', 'Angkatan', 'trim|required');
		$this->form_validation->set_rules('visi_misi_mahasiswa', 'Visi Misi ', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'nama_mahasiswa' => $this->input->post('nama_mahasiswa'),
				'program_studi' => $this->input->post('program_studi'),
				'angkatan_mahasiswa' => $this->input->post('angkatan_mahasiswa'),
				'visi_misi_mahasiswa' => $this->input->post('visi_misi_mahasiswa'),
				'updated' => date('Y-m-d H:i:s'),
			];

			
			$save_data_mahasiswa = $this->model_data_mahasiswa->store($save_data);
            

			if ($save_data_mahasiswa) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_data_mahasiswa;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/data_mahasiswa/edit/' . $save_data_mahasiswa, 'Edit Data Mahasiswa'),
						anchor('administrator/data_mahasiswa', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/data_mahasiswa/edit/' . $save_data_mahasiswa, 'Edit Data Mahasiswa')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/data_mahasiswa');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/data_mahasiswa');
				}
			}

		} else {
			$this->data['success'] = false;
			$this->data['message'] = 'Opss validation failed';
			$this->data['errors'] = $this->form_validation->error_array();
		}

		echo json_encode($this->data);
	}
	
		/**
	* Update view Data Mahasiswas
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('data_mahasiswa_update');

		$this->data['data_mahasiswa'] = $this->model_data_mahasiswa->find($id);

		$this->template->title('Data Visi Misi Mahasiswa Update');
		$this->render('backend/standart/administrator/data_mahasiswa/data_mahasiswa_update', $this->data);
	}

	/**
	* Update Data Mahasiswas
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('data_mahasiswa_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('nama_mahasiswa', 'Nama Mahasiswa', 'trim|required');
		$this->form_validation->set_rules('program_studi', 'Program Studi', 'trim|required');
		$this->form_validation->set_rules('angkatan_mahasiswa', 'Angkatan', 'trim|required');
		$this->form_validation->set_rules('visi_misi_mahasiswa', 'Visi Misi ', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'nama_mahasiswa' => $this->input->post('nama_mahasiswa'),
				'program_studi' => $this->input->post('program_studi'),
				'angkatan_mahasiswa' => $this->input->post('angkatan_mahasiswa'),
				'visi_misi_mahasiswa' => $this->input->post('visi_misi_mahasiswa'),
				'updated' => date('Y-m-d H:i:s'),
			];

			
			$save_data_mahasiswa = $this->model_data_mahasiswa->change($id, $save_data);

			if ($save_data_mahasiswa) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/data_mahasiswa', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/data_mahasiswa');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/data_mahasiswa');
				}
			}
		} else {
			$this->data['success'] = false;
			$this->data['message'] = 'Opss validation failed';
			$this->data['errors'] = $this->form_validation->error_array();
		}

		echo json_encode($this->data);
	}
	
	/**
	* delete Data Mahasiswas
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('data_mahasiswa_delete');

		$this->load->helper('file');

		$arr_id = $this->input->get('id');
		$remove = false;

		if (!empty($id)) {
			$remove = $this->_remove($id);
		} elseif (count($arr_id) >0) {
			foreach ($arr_id as $id) {
				$remove = $this->_remove($id);
			}
		}

		if ($remove) {
            set_message(cclang('has_been_deleted', 'data_mahasiswa'), 'success');
        } else {
            set_message(cclang('error_delete', 'data_mahasiswa'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Data Mahasiswas
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('data_mahasiswa_view');

		$this->data['data_mahasiswa'] = $this->model_data_mahasiswa->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Data Visi Misi Mahasiswa Detail');
		$this->render('backend/standart/administrator/data_mahasiswa/data_mahasiswa_view', $this->data);
	}
	
	/**
	* delete Data Mahasiswas
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$data_mahasiswa = $this->model_data_mahasiswa->find($id);

		
		
		return $this->model_data_mahasiswa->remove($id);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('data_mahasiswa_export');

		$this->model_data_mahasiswa->export('data_mahasiswa', 'data_mahasiswa');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('data_mahasiswa_export');

		$this->model_data_mahasiswa->pdf('data_mahasiswa', 'data_mahasiswa');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('data_mahasiswa_export');

		$table = $title = 'data_mahasiswa';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_data_mahasiswa->find($id);
        $fields = $result->list_fields();

        $content = $this->pdf->loadHtmlPdf('core_template/pdf/pdf_single', [
            'data' => $data,
            'fields' => $fields,
            'title' => $title
        ], TRUE);

        $this->pdf->initialize($config);
        $this->pdf->pdf->SetDisplayMode('fullpage');
        $this->pdf->writeHTML($content);
        $this->pdf->Output($table.'.pdf', 'H');
	}

	
}


/* End of file data_mahasiswa.php */
/* Location: ./application/controllers/administrator/Data Mahasiswa.php */