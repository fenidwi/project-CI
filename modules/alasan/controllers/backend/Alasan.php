<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Alasan Controller
*| --------------------------------------------------------------------------
*| Alasan site
*|
*/
class Alasan extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_alasan');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Alasans
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('alasan_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['alasans'] = $this->model_alasan->get($filter, $field, $this->limit_page, $offset);
		$this->data['alasan_counts'] = $this->model_alasan->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/alasan/index/',
			'total_rows'   => $this->model_alasan->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Kelebihan Astech.co.id List');
		$this->render('backend/standart/administrator/alasan/alasan_list', $this->data);
	}
	
	/**
	* Add new alasans
	*
	*/
	public function add()
	{
		$this->is_allowed('alasan_add');

		$this->template->title('Kelebihan Astech.co.id New');
		$this->render('backend/standart/administrator/alasan/alasan_add', $this->data);
	}

	/**
	* Add New Alasans
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('alasan_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('alasan_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('alasan_alasan_pict_name', 'Gambar', 'trim|required');
		

		if ($this->form_validation->run()) {
			$alasan_alasan_pict_uuid = $this->input->post('alasan_alasan_pict_uuid');
			$alasan_alasan_pict_name = $this->input->post('alasan_alasan_pict_name');
		
			$save_data = [
				'alasan_judul' => $this->input->post('alasan_judul'),
				'alasan_subjudul' => $this->input->post('alasan_subjudul'),
				'alasan_desk' => $this->input->post('alasan_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/alasan/')) {
				mkdir(FCPATH . '/uploads/alasan/');
			}

			if (!empty($alasan_alasan_pict_name)) {
				$alasan_alasan_pict_name_copy = date('YmdHis') . '-' . $alasan_alasan_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $alasan_alasan_pict_uuid . '/' . $alasan_alasan_pict_name, 
						FCPATH . 'uploads/alasan/' . $alasan_alasan_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/alasan/' . $alasan_alasan_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['alasan_pict'] = $alasan_alasan_pict_name_copy;
			}
		
			
			$save_alasan = $this->model_alasan->store($save_data);
            

			if ($save_alasan) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_alasan;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/alasan/edit/' . $save_alasan, 'Edit Alasan'),
						anchor('administrator/alasan', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/alasan/edit/' . $save_alasan, 'Edit Alasan')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/alasan');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/alasan');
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
	* Update view Alasans
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('alasan_update');

		$this->data['alasan'] = $this->model_alasan->find($id);

		$this->template->title('Kelebihan Astech.co.id Update');
		$this->render('backend/standart/administrator/alasan/alasan_update', $this->data);
	}

	/**
	* Update Alasans
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('alasan_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('alasan_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('alasan_alasan_pict_name', 'Gambar', 'trim|required');
		
		if ($this->form_validation->run()) {
			$alasan_alasan_pict_uuid = $this->input->post('alasan_alasan_pict_uuid');
			$alasan_alasan_pict_name = $this->input->post('alasan_alasan_pict_name');
		
			$save_data = [
				'alasan_judul' => $this->input->post('alasan_judul'),
				'alasan_subjudul' => $this->input->post('alasan_subjudul'),
				'alasan_desk' => $this->input->post('alasan_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/alasan/')) {
				mkdir(FCPATH . '/uploads/alasan/');
			}

			if (!empty($alasan_alasan_pict_uuid)) {
				$alasan_alasan_pict_name_copy = date('YmdHis') . '-' . $alasan_alasan_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $alasan_alasan_pict_uuid . '/' . $alasan_alasan_pict_name, 
						FCPATH . 'uploads/alasan/' . $alasan_alasan_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/alasan/' . $alasan_alasan_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['alasan_pict'] = $alasan_alasan_pict_name_copy;
			}
		
			
			$save_alasan = $this->model_alasan->change($id, $save_data);

			if ($save_alasan) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/alasan', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/alasan');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/alasan');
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
	* delete Alasans
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('alasan_delete');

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
            set_message(cclang('has_been_deleted', 'alasan'), 'success');
        } else {
            set_message(cclang('error_delete', 'alasan'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Alasans
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('alasan_view');

		$this->data['alasan'] = $this->model_alasan->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Kelebihan Astech.co.id Detail');
		$this->render('backend/standart/administrator/alasan/alasan_view', $this->data);
	}
	
	/**
	* delete Alasans
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$alasan = $this->model_alasan->find($id);

		if (!empty($alasan->alasan_pict)) {
			$path = FCPATH . '/uploads/alasan/' . $alasan->alasan_pict;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_alasan->remove($id);
	}
	
	/**
	* Upload Image Alasan	* 
	* @return JSON
	*/
	public function upload_alasan_pict_file()
	{
		if (!$this->is_allowed('alasan_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'alasan',
		]);
	}

	/**
	* Delete Image Alasan	* 
	* @return JSON
	*/
	public function delete_alasan_pict_file($uuid)
	{
		if (!$this->is_allowed('alasan_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'alasan_pict', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'alasan',
            'primary_key'       => 'alasan_id',
            'upload_path'       => 'uploads/alasan/'
        ]);
	}

	/**
	* Get Image Alasan	* 
	* @return JSON
	*/
	public function get_alasan_pict_file($id)
	{
		if (!$this->is_allowed('alasan_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$alasan = $this->model_alasan->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'alasan_pict', 
            'table_name'        => 'alasan',
            'primary_key'       => 'alasan_id',
            'upload_path'       => 'uploads/alasan/',
            'delete_endpoint'   => 'administrator/alasan/delete_alasan_pict_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('alasan_export');

		$this->model_alasan->export('alasan', 'alasan');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('alasan_export');

		$this->model_alasan->pdf('alasan', 'alasan');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('alasan_export');

		$table = $title = 'alasan';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_alasan->find($id);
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


/* End of file alasan.php */
/* Location: ./application/controllers/administrator/Alasan.php */