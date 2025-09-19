<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Team Controller
*| --------------------------------------------------------------------------
*| Team site
*|
*/
class Team extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_team');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Teams
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('team_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['teams'] = $this->model_team->get($filter, $field, $this->limit_page, $offset);
		$this->data['team_counts'] = $this->model_team->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/team/index/',
			'total_rows'   => $this->model_team->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Team Kami List');
		$this->render('backend/standart/administrator/team/team_list', $this->data);
	}
	
	/**
	* Add new teams
	*
	*/
	public function add()
	{
		$this->is_allowed('team_add');

		$this->template->title('Team Kami New');
		$this->render('backend/standart/administrator/team/team_add', $this->data);
	}

	/**
	* Add New Teams
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('team_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('team_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('team_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('team_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('team_team_pict_name', 'Gambar', 'trim|required');
		

		if ($this->form_validation->run()) {
			$team_team_pict_uuid = $this->input->post('team_team_pict_uuid');
			$team_team_pict_name = $this->input->post('team_team_pict_name');
		
			$save_data = [
				'team_judul' => $this->input->post('team_judul'),
				'team_subjudul' => $this->input->post('team_subjudul'),
				'team_desk' => $this->input->post('team_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/team/')) {
				mkdir(FCPATH . '/uploads/team/');
			}

			if (!empty($team_team_pict_name)) {
				$team_team_pict_name_copy = date('YmdHis') . '-' . $team_team_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $team_team_pict_uuid . '/' . $team_team_pict_name, 
						FCPATH . 'uploads/team/' . $team_team_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/team/' . $team_team_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['team_pict'] = $team_team_pict_name_copy;
			}
		
			
			$save_team = $this->model_team->store($save_data);
            

			if ($save_team) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_team;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/team/edit/' . $save_team, 'Edit Team'),
						anchor('administrator/team', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/team/edit/' . $save_team, 'Edit Team')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/team');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/team');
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
	* Update view Teams
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('team_update');

		$this->data['team'] = $this->model_team->find($id);

		$this->template->title('Team Kami Update');
		$this->render('backend/standart/administrator/team/team_update', $this->data);
	}

	/**
	* Update Teams
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('team_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('team_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('team_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('team_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('team_team_pict_name', 'Gambar', 'trim|required');
		
		if ($this->form_validation->run()) {
			$team_team_pict_uuid = $this->input->post('team_team_pict_uuid');
			$team_team_pict_name = $this->input->post('team_team_pict_name');
		
			$save_data = [
				'team_judul' => $this->input->post('team_judul'),
				'team_subjudul' => $this->input->post('team_subjudul'),
				'team_desk' => $this->input->post('team_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/team/')) {
				mkdir(FCPATH . '/uploads/team/');
			}

			if (!empty($team_team_pict_uuid)) {
				$team_team_pict_name_copy = date('YmdHis') . '-' . $team_team_pict_name;

				rename(FCPATH . 'uploads/tmp/' . $team_team_pict_uuid . '/' . $team_team_pict_name, 
						FCPATH . 'uploads/team/' . $team_team_pict_name_copy);

				if (!is_file(FCPATH . '/uploads/team/' . $team_team_pict_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['team_pict'] = $team_team_pict_name_copy;
			}
		
			
			$save_team = $this->model_team->change($id, $save_data);

			if ($save_team) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/team', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/team');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/team');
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
	* delete Teams
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('team_delete');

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
            set_message(cclang('has_been_deleted', 'team'), 'success');
        } else {
            set_message(cclang('error_delete', 'team'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Teams
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('team_view');

		$this->data['team'] = $this->model_team->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Team Kami Detail');
		$this->render('backend/standart/administrator/team/team_view', $this->data);
	}
	
	/**
	* delete Teams
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$team = $this->model_team->find($id);

		if (!empty($team->team_pict)) {
			$path = FCPATH . '/uploads/team/' . $team->team_pict;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_team->remove($id);
	}
	
	/**
	* Upload Image Team	* 
	* @return JSON
	*/
	public function upload_team_pict_file()
	{
		if (!$this->is_allowed('team_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'team',
		]);
	}

	/**
	* Delete Image Team	* 
	* @return JSON
	*/
	public function delete_team_pict_file($uuid)
	{
		if (!$this->is_allowed('team_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'team_pict', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'team',
            'primary_key'       => 'team_id',
            'upload_path'       => 'uploads/team/'
        ]);
	}

	/**
	* Get Image Team	* 
	* @return JSON
	*/
	public function get_team_pict_file($id)
	{
		if (!$this->is_allowed('team_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$team = $this->model_team->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'team_pict', 
            'table_name'        => 'team',
            'primary_key'       => 'team_id',
            'upload_path'       => 'uploads/team/',
            'delete_endpoint'   => 'administrator/team/delete_team_pict_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('team_export');

		$this->model_team->export('team', 'team');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('team_export');

		$this->model_team->pdf('team', 'team');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('team_export');

		$table = $title = 'team';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_team->find($id);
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


/* End of file team.php */
/* Location: ./application/controllers/administrator/Team.php */