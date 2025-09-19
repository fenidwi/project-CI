<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Milestone Controller
*| --------------------------------------------------------------------------
*| Milestone site
*|
*/
class Milestone extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_milestone');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Milestones
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('milestone_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['milestones'] = $this->model_milestone->get($filter, $field, $this->limit_page, $offset);
		$this->data['milestone_counts'] = $this->model_milestone->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/milestone/index/',
			'total_rows'   => $this->model_milestone->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Milestone Header List');
		$this->render('backend/standart/administrator/milestone/milestone_list', $this->data);
	}
	
	/**
	* Add new milestones
	*
	*/
	public function add()
	{
		$this->is_allowed('milestone_add');

		$this->template->title('Milestone Header New');
		$this->render('backend/standart/administrator/milestone/milestone_add', $this->data);
	}

	/**
	* Add New Milestones
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('milestone_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('milestone_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('milestone_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('milestone_milestone_pict_name', 'Gambar', 'trim|required');
		

		if ($this->form_validation->run()) {
			$milestone_milestone_pict_uuid = $this->input->post('milestone_milestone_pict_uuid');
			$milestone_milestone_pict_name = $this->input->post('milestone_milestone_pict_name');
		
			$save_data = [
				'milestone_judul' => $this->input->post('milestone_judul'),
				'milestone_subjudul' => $this->input->post('milestone_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/milestone/')) {
				mkdir(FCPATH . '/uploads/milestone/');
			}

			if (!empty($milestone_milestone_pict_name)) {
				$milestone_milestone_pict_name_copy = date('YmdHis') . '-' . $milestone_milestone_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $milestone_milestone_pict_uuid . '/' . $milestone_milestone_pict_name, 
						FCPATH . 'uploads/milestone/' . $milestone_milestone_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/milestone/' . $milestone_milestone_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['milestone_pict'] = $milestone_milestone_pict_name_copy;
			}
		
			
			$save_milestone = $this->model_milestone->store($save_data);
            

			if ($save_milestone) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_milestone;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/milestone/edit/' . $save_milestone, 'Edit Milestone'),
						anchor('administrator/milestone', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/milestone/edit/' . $save_milestone, 'Edit Milestone')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/milestone');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/milestone');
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
	* Update view Milestones
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('milestone_update');

		$this->data['milestone'] = $this->model_milestone->find($id);

		$this->template->title('Milestone Header Update');
		$this->render('backend/standart/administrator/milestone/milestone_update', $this->data);
	}

	/**
	* Update Milestones
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('milestone_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('milestone_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('milestone_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('milestone_milestone_pict_name', 'Gambar', 'trim|required');
		
		if ($this->form_validation->run()) {
			$milestone_milestone_pict_uuid = $this->input->post('milestone_milestone_pict_uuid');
			$milestone_milestone_pict_name = $this->input->post('milestone_milestone_pict_name');
		
			$save_data = [
				'milestone_judul' => $this->input->post('milestone_judul'),
				'milestone_subjudul' => $this->input->post('milestone_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/milestone/')) {
				mkdir(FCPATH . '/uploads/milestone/');
			}

			if (!empty($milestone_milestone_pict_uuid)) {
				$milestone_milestone_pict_name_copy = date('YmdHis') . '-' . $milestone_milestone_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $milestone_milestone_pict_uuid . '/' . $milestone_milestone_pict_name, 
						FCPATH . 'uploads/milestone/' . $milestone_milestone_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/milestone/' . $milestone_milestone_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['milestone_pict'] = $milestone_milestone_pict_name_copy;
			}
		
			
			$save_milestone = $this->model_milestone->change($id, $save_data);

			if ($save_milestone) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/milestone', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/milestone');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/milestone');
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
	* delete Milestones
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('milestone_delete');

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
            set_message(cclang('has_been_deleted', 'milestone'), 'success');
        } else {
            set_message(cclang('error_delete', 'milestone'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Milestones
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('milestone_view');

		$this->data['milestone'] = $this->model_milestone->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Milestone Header Detail');
		$this->render('backend/standart/administrator/milestone/milestone_view', $this->data);
	}
	
	/**
	* delete Milestones
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$milestone = $this->model_milestone->find($id);

		if (!empty($milestone->milestone_pict)) {
			$path = FCPATH . '/uploads/milestone/' . $milestone->milestone_pict;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_milestone->remove($id);
	}
	
	/**
	* Upload Image Milestone	* 
	* @return JSON
	*/
	public function upload_milestone_pict_file()
	{
		if (!$this->is_allowed('milestone_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'milestone',
		]);
	}

	/**
	* Delete Image Milestone	* 
	* @return JSON
	*/
	public function delete_milestone_pict_file($uuid)
	{
		if (!$this->is_allowed('milestone_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'milestone_pict', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'milestone',
            'primary_key'       => 'milestone_id',
            'upload_path'       => 'uploads/milestone/'
        ]);
	}

	/**
	* Get Image Milestone	* 
	* @return JSON
	*/
	public function get_milestone_pict_file($id)
	{
		if (!$this->is_allowed('milestone_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$milestone = $this->model_milestone->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'milestone_pict', 
            'table_name'        => 'milestone',
            'primary_key'       => 'milestone_id',
            'upload_path'       => 'uploads/milestone/',
            'delete_endpoint'   => 'administrator/milestone/delete_milestone_pict_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('milestone_export');

		$this->model_milestone->export('milestone', 'milestone');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('milestone_export');

		$this->model_milestone->pdf('milestone', 'milestone');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('milestone_export');

		$table = $title = 'milestone';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_milestone->find($id);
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


/* End of file milestone.php */
/* Location: ./application/controllers/administrator/Milestone.php */