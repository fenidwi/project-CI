<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Support Controller
*| --------------------------------------------------------------------------
*| Support site
*|
*/
class Support extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_support');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Supports
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('support_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['supports'] = $this->model_support->get($filter, $field, $this->limit_page, $offset);
		$this->data['support_counts'] = $this->model_support->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/support/index/',
			'total_rows'   => $this->model_support->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Support List');
		$this->render('backend/standart/administrator/support/support_list', $this->data);
	}
	
	/**
	* Add new supports
	*
	*/
	public function add()
	{
		$this->is_allowed('support_add');

		$this->template->title('Support New');
		$this->render('backend/standart/administrator/support/support_add', $this->data);
	}

	/**
	* Add New Supports
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('support_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('support_support_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('support_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('support_deskripsi', 'Deskripsi', 'trim|required');
		

		if ($this->form_validation->run()) {
			$support_support_icon_uuid = $this->input->post('support_support_icon_uuid');
			$support_support_icon_name = $this->input->post('support_support_icon_name');
		
			$save_data = [
				'support_judul' => $this->input->post('support_judul'),
				'support_deskripsi' => $this->input->post('support_deskripsi'),
			];

			if (!is_dir(FCPATH . '/uploads/support/')) {
				mkdir(FCPATH . '/uploads/support/');
			}

			if (!empty($support_support_icon_name)) {
				$support_support_icon_name_copy = date('YmdHis') . '-' . $support_support_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $support_support_icon_uuid . '/' . $support_support_icon_name, 
						FCPATH . 'uploads/support/' . $support_support_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/support/' . $support_support_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['support_icon'] = $support_support_icon_name_copy;
			}
		
			
			$save_support = $this->model_support->store($save_data);
            

			if ($save_support) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_support;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/support/edit/' . $save_support, 'Edit Support'),
						anchor('administrator/support', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/support/edit/' . $save_support, 'Edit Support')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/support');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/support');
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
	* Update view Supports
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('support_update');

		$this->data['support'] = $this->model_support->find($id);

		$this->template->title('Support Update');
		$this->render('backend/standart/administrator/support/support_update', $this->data);
	}

	/**
	* Update Supports
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('support_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('support_support_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('support_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('support_deskripsi', 'Deskripsi', 'trim|required');
		
		if ($this->form_validation->run()) {
			$support_support_icon_uuid = $this->input->post('support_support_icon_uuid');
			$support_support_icon_name = $this->input->post('support_support_icon_name');
		
			$save_data = [
				'support_judul' => $this->input->post('support_judul'),
				'support_deskripsi' => $this->input->post('support_deskripsi'),
			];

			if (!is_dir(FCPATH . '/uploads/support/')) {
				mkdir(FCPATH . '/uploads/support/');
			}

			if (!empty($support_support_icon_uuid)) {
				$support_support_icon_name_copy = date('YmdHis') . '-' . $support_support_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $support_support_icon_uuid . '/' . $support_support_icon_name, 
						FCPATH . 'uploads/support/' . $support_support_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/support/' . $support_support_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['support_icon'] = $support_support_icon_name_copy;
			}
		
			
			$save_support = $this->model_support->change($id, $save_data);

			if ($save_support) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/support', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/support');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/support');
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
	* delete Supports
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('support_delete');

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
            set_message(cclang('has_been_deleted', 'support'), 'success');
        } else {
            set_message(cclang('error_delete', 'support'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Supports
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('support_view');

		$this->data['support'] = $this->model_support->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Support Detail');
		$this->render('backend/standart/administrator/support/support_view', $this->data);
	}
	
	/**
	* delete Supports
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$support = $this->model_support->find($id);

		if (!empty($support->support_icon)) {
			$path = FCPATH . '/uploads/support/' . $support->support_icon;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_support->remove($id);
	}
	
	/**
	* Upload Image Support	* 
	* @return JSON
	*/
	public function upload_support_icon_file()
	{
		if (!$this->is_allowed('support_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'support',
		]);
	}

	/**
	* Delete Image Support	* 
	* @return JSON
	*/
	public function delete_support_icon_file($uuid)
	{
		if (!$this->is_allowed('support_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'support_icon', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'support',
            'primary_key'       => 'support_id',
            'upload_path'       => 'uploads/support/'
        ]);
	}

	/**
	* Get Image Support	* 
	* @return JSON
	*/
	public function get_support_icon_file($id)
	{
		if (!$this->is_allowed('support_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$support = $this->model_support->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'support_icon', 
            'table_name'        => 'support',
            'primary_key'       => 'support_id',
            'upload_path'       => 'uploads/support/',
            'delete_endpoint'   => 'administrator/support/delete_support_icon_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('support_export');

		$this->model_support->export('support', 'support');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('support_export');

		$this->model_support->pdf('support', 'support');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('support_export');

		$table = $title = 'support';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_support->find($id);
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


/* End of file support.php */
/* Location: ./application/controllers/administrator/Support.php */