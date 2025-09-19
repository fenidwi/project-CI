<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| About Us Controller
*| --------------------------------------------------------------------------
*| About Us site
*|
*/
class About_us extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_about_us');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all About Uss
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('about_us_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['about_uss'] = $this->model_about_us->get($filter, $field, $this->limit_page, $offset);
		$this->data['about_us_counts'] = $this->model_about_us->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/about_us/index/',
			'total_rows'   => $this->model_about_us->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('About Us List');
		$this->render('backend/standart/administrator/about_us/about_us_list', $this->data);
	}
	
	/**
	* Add new about_uss
	*
	*/
	public function add()
	{
		$this->is_allowed('about_us_add');

		$this->template->title('About Us New');
		$this->render('backend/standart/administrator/about_us/about_us_add', $this->data);
	}

	/**
	* Add New About Uss
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('about_us_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('about_us_aboutus_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('aboutus_desk', 'Deskripsi', 'trim|required');
		

		if ($this->form_validation->run()) {
			$about_us_aboutus_background_uuid = $this->input->post('about_us_aboutus_background_uuid');
			$about_us_aboutus_background_name = $this->input->post('about_us_aboutus_background_name');
		
			$save_data = [
				'aboutus_desk' => $this->input->post('aboutus_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/about_us/')) {
				mkdir(FCPATH . '/uploads/about_us/');
			}

			if (!empty($about_us_aboutus_background_name)) {
				$about_us_aboutus_background_name_copy = date('YmdHis') . '-' . $about_us_aboutus_background_name;

				rename(FCPATH . 'uploads/tmp/' . $about_us_aboutus_background_uuid . '/' . $about_us_aboutus_background_name, 
						FCPATH . 'uploads/about_us/' . $about_us_aboutus_background_name_copy);

				if (!is_file(FCPATH . '/uploads/about_us/' . $about_us_aboutus_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['aboutus_background'] = $about_us_aboutus_background_name_copy;
			}
		
			
			$save_about_us = $this->model_about_us->store($save_data);
            

			if ($save_about_us) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_about_us;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/about_us/edit/' . $save_about_us, 'Edit About Us'),
						anchor('administrator/about_us', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/about_us/edit/' . $save_about_us, 'Edit About Us')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/about_us');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/about_us');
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
	* Update view About Uss
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('about_us_update');

		$this->data['about_us'] = $this->model_about_us->find($id);

		$this->template->title('About Us Update');
		$this->render('backend/standart/administrator/about_us/about_us_update', $this->data);
	}

	/**
	* Update About Uss
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('about_us_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('about_us_aboutus_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('aboutus_desk', 'Deskripsi', 'trim|required');
		
		if ($this->form_validation->run()) {
			$about_us_aboutus_background_uuid = $this->input->post('about_us_aboutus_background_uuid');
			$about_us_aboutus_background_name = $this->input->post('about_us_aboutus_background_name');
		
			$save_data = [
				'aboutus_desk' => $this->input->post('aboutus_desk'),
			];

			if (!is_dir(FCPATH . '/uploads/about_us/')) {
				mkdir(FCPATH . '/uploads/about_us/');
			}

			if (!empty($about_us_aboutus_background_uuid)) {
				$about_us_aboutus_background_name_copy = date('YmdHis') . '-' . $about_us_aboutus_background_name;

				rename(FCPATH . 'uploads/tmp/' . $about_us_aboutus_background_uuid . '/' . $about_us_aboutus_background_name, 
						FCPATH . 'uploads/about_us/' . $about_us_aboutus_background_name_copy);

				if (!is_file(FCPATH . '/uploads/about_us/' . $about_us_aboutus_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['aboutus_background'] = $about_us_aboutus_background_name_copy;
			}
		
			
			$save_about_us = $this->model_about_us->change($id, $save_data);

			if ($save_about_us) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/about_us', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/about_us');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/about_us');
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
	* delete About Uss
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('about_us_delete');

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
            set_message(cclang('has_been_deleted', 'about_us'), 'success');
        } else {
            set_message(cclang('error_delete', 'about_us'), 'error');
        }

		redirect_back();
	}

		/**
	* View view About Uss
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('about_us_view');

		$this->data['about_us'] = $this->model_about_us->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('About Us Detail');
		$this->render('backend/standart/administrator/about_us/about_us_view', $this->data);
	}
	
	/**
	* delete About Uss
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$about_us = $this->model_about_us->find($id);

		if (!empty($about_us->aboutus_background)) {
			$path = FCPATH . '/uploads/about_us/' . $about_us->aboutus_background;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_about_us->remove($id);
	}
	
	/**
	* Upload Image About Us	* 
	* @return JSON
	*/
	public function upload_aboutus_background_file()
	{
		if (!$this->is_allowed('about_us_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'about_us',
		]);
	}

	/**
	* Delete Image About Us	* 
	* @return JSON
	*/
	public function delete_aboutus_background_file($uuid)
	{
		if (!$this->is_allowed('about_us_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'aboutus_background', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'about_us',
            'primary_key'       => 'aboutus_id',
            'upload_path'       => 'uploads/about_us/'
        ]);
	}

	/**
	* Get Image About Us	* 
	* @return JSON
	*/
	public function get_aboutus_background_file($id)
	{
		if (!$this->is_allowed('about_us_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$about_us = $this->model_about_us->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'aboutus_background', 
            'table_name'        => 'about_us',
            'primary_key'       => 'aboutus_id',
            'upload_path'       => 'uploads/about_us/',
            'delete_endpoint'   => 'administrator/about_us/delete_aboutus_background_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('about_us_export');

		$this->model_about_us->export('about_us', 'about_us');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('about_us_export');

		$this->model_about_us->pdf('about_us', 'about_us');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('about_us_export');

		$table = $title = 'about_us';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_about_us->find($id);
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


/* End of file about_us.php */
/* Location: ./application/controllers/administrator/About Us.php */