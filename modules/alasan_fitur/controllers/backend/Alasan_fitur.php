<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Alasan Fitur Controller
*| --------------------------------------------------------------------------
*| Alasan Fitur site
*|
*/
class Alasan_fitur extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_alasan_fitur');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Alasan Fiturs
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('alasan_fitur_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['alasan_fiturs'] = $this->model_alasan_fitur->get($filter, $field, $this->limit_page, $offset);
		$this->data['alasan_fitur_counts'] = $this->model_alasan_fitur->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/alasan_fitur/index/',
			'total_rows'   => $this->model_alasan_fitur->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Layanan Terbaik Kami List');
		$this->render('backend/standart/administrator/alasan_fitur/alasan_fitur_list', $this->data);
	}
	
	/**
	* Add new alasan_fiturs
	*
	*/
	public function add()
	{
		$this->is_allowed('alasan_fitur_add');

		$this->template->title('Layanan Terbaik Kami New');
		$this->render('backend/standart/administrator/alasan_fitur/alasan_fitur_add', $this->data);
	}

	/**
	* Add New Alasan Fiturs
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('alasan_fitur_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('alasan_fitur_alasan_fitur_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('alasan_fitur_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_fitur_desk', 'Deskripsi', 'trim|required');
		

		if ($this->form_validation->run()) {
			$alasan_fitur_alasan_fitur_icon_uuid = $this->input->post('alasan_fitur_alasan_fitur_icon_uuid');
			$alasan_fitur_alasan_fitur_icon_name = $this->input->post('alasan_fitur_alasan_fitur_icon_name');
		
			$save_data = [
				'alasan_fitur_judul' => $this->input->post('alasan_fitur_judul'),
				'alasan_fitur_desk' => $this->input->post('alasan_fitur_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/alasan_fitur/')) {
				mkdir(FCPATH . '/uploads/alasan_fitur/');
			}

			if (!empty($alasan_fitur_alasan_fitur_icon_name)) {
				$alasan_fitur_alasan_fitur_icon_name_copy = date('YmdHis') . '-' . $alasan_fitur_alasan_fitur_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $alasan_fitur_alasan_fitur_icon_uuid . '/' . $alasan_fitur_alasan_fitur_icon_name, 
						FCPATH . 'uploads/alasan_fitur/' . $alasan_fitur_alasan_fitur_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/alasan_fitur/' . $alasan_fitur_alasan_fitur_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['alasan_fitur_icon'] = $alasan_fitur_alasan_fitur_icon_name_copy;
			}
		
			
			$save_alasan_fitur = $this->model_alasan_fitur->store($save_data);
            

			if ($save_alasan_fitur) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_alasan_fitur;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/alasan_fitur/edit/' . $save_alasan_fitur, 'Edit Alasan Fitur'),
						anchor('administrator/alasan_fitur', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/alasan_fitur/edit/' . $save_alasan_fitur, 'Edit Alasan Fitur')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/alasan_fitur');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/alasan_fitur');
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
	* Update view Alasan Fiturs
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('alasan_fitur_update');

		$this->data['alasan_fitur'] = $this->model_alasan_fitur->find($id);

		$this->template->title('Layanan Terbaik Kami Update');
		$this->render('backend/standart/administrator/alasan_fitur/alasan_fitur_update', $this->data);
	}

	/**
	* Update Alasan Fiturs
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('alasan_fitur_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('alasan_fitur_alasan_fitur_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('alasan_fitur_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('alasan_fitur_desk', 'Deskripsi', 'trim|required');
		
		if ($this->form_validation->run()) {
			$alasan_fitur_alasan_fitur_icon_uuid = $this->input->post('alasan_fitur_alasan_fitur_icon_uuid');
			$alasan_fitur_alasan_fitur_icon_name = $this->input->post('alasan_fitur_alasan_fitur_icon_name');
		
			$save_data = [
				'alasan_fitur_judul' => $this->input->post('alasan_fitur_judul'),
				'alasan_fitur_desk' => $this->input->post('alasan_fitur_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/alasan_fitur/')) {
				mkdir(FCPATH . '/uploads/alasan_fitur/');
			}

			if (!empty($alasan_fitur_alasan_fitur_icon_uuid)) {
				$alasan_fitur_alasan_fitur_icon_name_copy = date('YmdHis') . '-' . $alasan_fitur_alasan_fitur_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $alasan_fitur_alasan_fitur_icon_uuid . '/' . $alasan_fitur_alasan_fitur_icon_name, 
						FCPATH . 'uploads/alasan_fitur/' . $alasan_fitur_alasan_fitur_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/alasan_fitur/' . $alasan_fitur_alasan_fitur_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['alasan_fitur_icon'] = $alasan_fitur_alasan_fitur_icon_name_copy;
			}
		
			
			$save_alasan_fitur = $this->model_alasan_fitur->change($id, $save_data);

			if ($save_alasan_fitur) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/alasan_fitur', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/alasan_fitur');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/alasan_fitur');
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
	* delete Alasan Fiturs
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('alasan_fitur_delete');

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
            set_message(cclang('has_been_deleted', 'alasan_fitur'), 'success');
        } else {
            set_message(cclang('error_delete', 'alasan_fitur'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Alasan Fiturs
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('alasan_fitur_view');

		$this->data['alasan_fitur'] = $this->model_alasan_fitur->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Layanan Terbaik Kami Detail');
		$this->render('backend/standart/administrator/alasan_fitur/alasan_fitur_view', $this->data);
	}
	
	/**
	* delete Alasan Fiturs
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$alasan_fitur = $this->model_alasan_fitur->find($id);

		if (!empty($alasan_fitur->alasan_fitur_icon)) {
			$path = FCPATH . '/uploads/alasan_fitur/' . $alasan_fitur->alasan_fitur_icon;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_alasan_fitur->remove($id);
	}
	
	/**
	* Upload Image Alasan Fitur	* 
	* @return JSON
	*/
	public function upload_alasan_fitur_icon_file()
	{
		if (!$this->is_allowed('alasan_fitur_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'alasan_fitur',
		]);
	}

	/**
	* Delete Image Alasan Fitur	* 
	* @return JSON
	*/
	public function delete_alasan_fitur_icon_file($uuid)
	{
		if (!$this->is_allowed('alasan_fitur_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'alasan_fitur_icon', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'alasan_fitur',
            'primary_key'       => 'alasan_fitur_id',
            'upload_path'       => 'uploads/alasan_fitur/'
        ]);
	}

	/**
	* Get Image Alasan Fitur	* 
	* @return JSON
	*/
	public function get_alasan_fitur_icon_file($id)
	{
		if (!$this->is_allowed('alasan_fitur_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$alasan_fitur = $this->model_alasan_fitur->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'alasan_fitur_icon', 
            'table_name'        => 'alasan_fitur',
            'primary_key'       => 'alasan_fitur_id',
            'upload_path'       => 'uploads/alasan_fitur/',
            'delete_endpoint'   => 'administrator/alasan_fitur/delete_alasan_fitur_icon_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('alasan_fitur_export');

		$this->model_alasan_fitur->export('alasan_fitur', 'alasan_fitur');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('alasan_fitur_export');

		$this->model_alasan_fitur->pdf('alasan_fitur', 'alasan_fitur');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('alasan_fitur_export');

		$table = $title = 'alasan_fitur';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_alasan_fitur->find($id);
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


/* End of file alasan_fitur.php */
/* Location: ./application/controllers/administrator/Alasan Fitur.php */