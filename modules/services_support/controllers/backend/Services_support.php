<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Services Support Controller
*| --------------------------------------------------------------------------
*| Services Support site
*|
*/
class Services_support extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_services_support');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Services Supports
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('services_support_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['services_supports'] = $this->model_services_support->get($filter, $field, $this->limit_page, $offset);
		$this->data['services_support_counts'] = $this->model_services_support->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/services_support/index/',
			'total_rows'   => $this->model_services_support->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Services And Support List');
		$this->render('backend/standart/administrator/services_support/services_support_list', $this->data);
	}
	
	/**
	* Add new services_supports
	*
	*/
	public function add()
	{
		$this->is_allowed('services_support_add');

		$this->template->title('Services And Support New');
		$this->render('backend/standart/administrator/services_support/services_support_add', $this->data);
	}

	/**
	* Add New Services Supports
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('services_support_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('services_support_services_support_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('services_support_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('services_support_subjudul', 'Sub Judul', 'trim|required');
		

		if ($this->form_validation->run()) {
			$services_support_services_support_background_uuid = $this->input->post('services_support_services_support_background_uuid');
			$services_support_services_support_background_name = $this->input->post('services_support_services_support_background_name');
		
			$save_data = [
				'services_support_judul' => $this->input->post('services_support_judul'),
				'services_support_subjudul' => $this->input->post('services_support_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/services_support/')) {
				mkdir(FCPATH . '/uploads/services_support/');
			}

			if (!empty($services_support_services_support_background_name)) {
				$services_support_services_support_background_name_copy = date('YmdHis') . '-' . $services_support_services_support_background_name;

				rename(FCPATH . 'uploads/tmp/' . $services_support_services_support_background_uuid . '/' . $services_support_services_support_background_name, 
						FCPATH . 'uploads/services_support/' . $services_support_services_support_background_name_copy);

				if (!is_file(FCPATH . '/uploads/services_support/' . $services_support_services_support_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['services_support_background'] = $services_support_services_support_background_name_copy;
			}
		
			
			$save_services_support = $this->model_services_support->store($save_data);
            

			if ($save_services_support) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_services_support;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/services_support/edit/' . $save_services_support, 'Edit Services Support'),
						anchor('administrator/services_support', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/services_support/edit/' . $save_services_support, 'Edit Services Support')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/services_support');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/services_support');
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
	* Update view Services Supports
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('services_support_update');

		$this->data['services_support'] = $this->model_services_support->find($id);

		$this->template->title('Services And Support Update');
		$this->render('backend/standart/administrator/services_support/services_support_update', $this->data);
	}

	/**
	* Update Services Supports
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('services_support_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('services_support_services_support_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('services_support_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('services_support_subjudul', 'Sub Judul', 'trim|required');
		
		if ($this->form_validation->run()) {
			$services_support_services_support_background_uuid = $this->input->post('services_support_services_support_background_uuid');
			$services_support_services_support_background_name = $this->input->post('services_support_services_support_background_name');
		
			$save_data = [
				'services_support_judul' => $this->input->post('services_support_judul'),
				'services_support_subjudul' => $this->input->post('services_support_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/services_support/')) {
				mkdir(FCPATH . '/uploads/services_support/');
			}

			if (!empty($services_support_services_support_background_uuid)) {
				$services_support_services_support_background_name_copy = date('YmdHis') . '-' . $services_support_services_support_background_name;

				rename(FCPATH . 'uploads/tmp/' . $services_support_services_support_background_uuid . '/' . $services_support_services_support_background_name, 
						FCPATH . 'uploads/services_support/' . $services_support_services_support_background_name_copy);

				if (!is_file(FCPATH . '/uploads/services_support/' . $services_support_services_support_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['services_support_background'] = $services_support_services_support_background_name_copy;
			}
		
			
			$save_services_support = $this->model_services_support->change($id, $save_data);

			if ($save_services_support) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/services_support', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/services_support');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/services_support');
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
	* delete Services Supports
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('services_support_delete');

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
            set_message(cclang('has_been_deleted', 'services_support'), 'success');
        } else {
            set_message(cclang('error_delete', 'services_support'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Services Supports
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('services_support_view');

		$this->data['services_support'] = $this->model_services_support->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Services And Support Detail');
		$this->render('backend/standart/administrator/services_support/services_support_view', $this->data);
	}
	
	/**
	* delete Services Supports
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$services_support = $this->model_services_support->find($id);

		if (!empty($services_support->services_support_background)) {
			$path = FCPATH . '/uploads/services_support/' . $services_support->services_support_background;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_services_support->remove($id);
	}
	
	/**
	* Upload Image Services Support	* 
	* @return JSON
	*/
	public function upload_services_support_background_file()
	{
		if (!$this->is_allowed('services_support_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'services_support',
		]);
	}

	/**
	* Delete Image Services Support	* 
	* @return JSON
	*/
	public function delete_services_support_background_file($uuid)
	{
		if (!$this->is_allowed('services_support_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'services_support_background', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'services_support',
            'primary_key'       => 'services_support_id',
            'upload_path'       => 'uploads/services_support/'
        ]);
	}

	/**
	* Get Image Services Support	* 
	* @return JSON
	*/
	public function get_services_support_background_file($id)
	{
		if (!$this->is_allowed('services_support_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$services_support = $this->model_services_support->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'services_support_background', 
            'table_name'        => 'services_support',
            'primary_key'       => 'services_support_id',
            'upload_path'       => 'uploads/services_support/',
            'delete_endpoint'   => 'administrator/services_support/delete_services_support_background_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('services_support_export');

		$this->model_services_support->export('services_support', 'services_support');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('services_support_export');

		$this->model_services_support->pdf('services_support', 'services_support');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('services_support_export');

		$table = $title = 'services_support';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_services_support->find($id);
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


/* End of file services_support.php */
/* Location: ./application/controllers/administrator/Services Support.php */