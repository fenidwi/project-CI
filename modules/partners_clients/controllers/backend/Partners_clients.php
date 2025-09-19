<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Partners Clients Controller
*| --------------------------------------------------------------------------
*| Partners Clients site
*|
*/
class Partners_clients extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_partners_clients');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Partners Clientss
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('partners_clients_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['partners_clientss'] = $this->model_partners_clients->get($filter, $field, $this->limit_page, $offset);
		$this->data['partners_clients_counts'] = $this->model_partners_clients->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/partners_clients/index/',
			'total_rows'   => $this->model_partners_clients->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Partners And Clients List');
		$this->render('backend/standart/administrator/partners_clients/partners_clients_list', $this->data);
	}
	
	/**
	* Add new partners_clientss
	*
	*/
	public function add()
	{
		$this->is_allowed('partners_clients_add');

		$this->template->title('Partners And Clients New');
		$this->render('backend/standart/administrator/partners_clients/partners_clients_add', $this->data);
	}

	/**
	* Add New Partners Clientss
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('partners_clients_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('partners_clients_Judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('partners_clients_Subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('partners_clients_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('partners_clients_partners_clients_logo1_name[]', 'Gambar Logo Perusahaan', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'partners_clients_Judul' => $this->input->post('partners_clients_Judul'),
				'partners_clients_Subjudul' => $this->input->post('partners_clients_Subjudul'),
				'partners_clients_desk' => $this->input->post('partners_clients_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/partners_clients/')) {
				mkdir(FCPATH . '/uploads/partners_clients/');
			}

			if (count((array) $this->input->post('partners_clients_partners_clients_logo1_name'))) {
				foreach ((array) $_POST['partners_clients_partners_clients_logo1_name'] as $idx => $file_name) {
					$partners_clients_partners_clients_logo1_name_copy = date('YmdHis') . '-' . $file_name;

					rename(FCPATH . 'uploads/tmp/' . $_POST['partners_clients_partners_clients_logo1_uuid'][$idx] . '/' .  $file_name, 
							FCPATH . 'uploads/partners_clients/' . $partners_clients_partners_clients_logo1_name_copy);

					$listed_image[] = $partners_clients_partners_clients_logo1_name_copy;

					if (!is_file(FCPATH . '/uploads/partners_clients/' . $partners_clients_partners_clients_logo1_name_copy)) {
						echo json_encode([
							'success' => false,
							'message' => 'Error uploading file'
							]);
						exit;
					}
				}

				$save_data['partners_clients_logo1'] = implode($listed_image, ',');
			}
		
			
			$save_partners_clients = $this->model_partners_clients->store($save_data);
            

			if ($save_partners_clients) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_partners_clients;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/partners_clients/edit/' . $save_partners_clients, 'Edit Partners Clients'),
						anchor('administrator/partners_clients', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/partners_clients/edit/' . $save_partners_clients, 'Edit Partners Clients')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/partners_clients');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/partners_clients');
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
	* Update view Partners Clientss
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('partners_clients_update');

		$this->data['partners_clients'] = $this->model_partners_clients->find($id);

		$this->template->title('Partners And Clients Update');
		$this->render('backend/standart/administrator/partners_clients/partners_clients_update', $this->data);
	}

	/**
	* Update Partners Clientss
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('partners_clients_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('partners_clients_Judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('partners_clients_Subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('partners_clients_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('partners_clients_partners_clients_logo1_name[]', 'Gambar Logo Perusahaan', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'partners_clients_Judul' => $this->input->post('partners_clients_Judul'),
				'partners_clients_Subjudul' => $this->input->post('partners_clients_Subjudul'),
				'partners_clients_desk' => $this->input->post('partners_clients_desk'),
			];

			$listed_image = [];
			if (count((array) $this->input->post('partners_clients_partners_clients_logo1_name'))) {
				foreach ((array) $_POST['partners_clients_partners_clients_logo1_name'] as $idx => $file_name) {
					if (isset($_POST['partners_clients_partners_clients_logo1_uuid'][$idx]) AND !empty($_POST['partners_clients_partners_clients_logo1_uuid'][$idx])) {
						$partners_clients_partners_clients_logo1_name_copy = date('YmdHis') . '-' . $file_name;

						rename(FCPATH . 'uploads/tmp/' . $_POST['partners_clients_partners_clients_logo1_uuid'][$idx] . '/' .  $file_name, 
								FCPATH . 'uploads/partners_clients/' . $partners_clients_partners_clients_logo1_name_copy);

						$listed_image[] = $partners_clients_partners_clients_logo1_name_copy;

						if (!is_file(FCPATH . '/uploads/partners_clients/' . $partners_clients_partners_clients_logo1_name_copy)) {
							echo json_encode([
								'success' => false,
								'message' => 'Error uploading file'
								]);
							exit;
						}
					} else {
						$listed_image[] = $file_name;
					}
				}
			}
			
			$save_data['partners_clients_logo1'] = implode($listed_image, ',');
		
			
			$save_partners_clients = $this->model_partners_clients->change($id, $save_data);

			if ($save_partners_clients) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/partners_clients', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/partners_clients');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/partners_clients');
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
	* delete Partners Clientss
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('partners_clients_delete');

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
            set_message(cclang('has_been_deleted', 'partners_clients'), 'success');
        } else {
            set_message(cclang('error_delete', 'partners_clients'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Partners Clientss
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('partners_clients_view');

		$this->data['partners_clients'] = $this->model_partners_clients->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Partners And Clients Detail');
		$this->render('backend/standart/administrator/partners_clients/partners_clients_view', $this->data);
	}
	
	/**
	* delete Partners Clientss
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$partners_clients = $this->model_partners_clients->find($id);

		
		if (!empty($partners_clients->partners_clients_logo1)) {
			foreach ((array) explode(',', $partners_clients->partners_clients_logo1) as $filename) {
				$path = FCPATH . '/uploads/partners_clients/' . $filename;

				if (is_file($path)) {
					$delete_file = unlink($path);
				}
			}
		}
		
		return $this->model_partners_clients->remove($id);
	}
	
	
	/**
	* Upload Image Partners Clients	* 
	* @return JSON
	*/
	public function upload_partners_clients_logo1_file()
	{
		if (!$this->is_allowed('partners_clients_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'partners_clients',
		]);
	}

	/**
	* Delete Image Partners Clients	* 
	* @return JSON
	*/
	public function delete_partners_clients_logo1_file($uuid)
	{
		if (!$this->is_allowed('partners_clients_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'partners_clients_logo1', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'partners_clients',
            'primary_key'       => 'partners_clients_id',
            'upload_path'       => 'uploads/partners_clients/'
        ]);
	}

	/**
	* Get Image Partners Clients	* 
	* @return JSON
	*/
	public function get_partners_clients_logo1_file($id)
	{
		if (!$this->is_allowed('partners_clients_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$partners_clients = $this->model_partners_clients->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'partners_clients_logo1', 
            'table_name'        => 'partners_clients',
            'primary_key'       => 'partners_clients_id',
            'upload_path'       => 'uploads/partners_clients/',
            'delete_endpoint'   => 'administrator/partners_clients/delete_partners_clients_logo1_file'
        ]);
	}
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('partners_clients_export');

		$this->model_partners_clients->export('partners_clients', 'partners_clients');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('partners_clients_export');

		$this->model_partners_clients->pdf('partners_clients', 'partners_clients');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('partners_clients_export');

		$table = $title = 'partners_clients';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_partners_clients->find($id);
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


/* End of file partners_clients.php */
/* Location: ./application/controllers/administrator/Partners Clients.php */