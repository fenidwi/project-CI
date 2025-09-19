<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Hero Banner Controller
*| --------------------------------------------------------------------------
*| Hero Banner site
*|
*/
class Hero_banner extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_hero_banner');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Hero Banners
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('hero_banner_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['hero_banners'] = $this->model_hero_banner->get($filter, $field, $this->limit_page, $offset);
		$this->data['hero_banner_counts'] = $this->model_hero_banner->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/hero_banner/index/',
			'total_rows'   => $this->model_hero_banner->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Hero Banner List');
		$this->render('backend/standart/administrator/hero_banner/hero_banner_list', $this->data);
	}
	
	/**
	* Add new hero_banners
	*
	*/
	public function add()
	{
		$this->is_allowed('hero_banner_add');

		$this->template->title('Hero Banner New');
		$this->render('backend/standart/administrator/hero_banner/hero_banner_add', $this->data);
	}

	/**
	* Add New Hero Banners
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('hero_banner_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('hero_banner_hero_banner_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('hero_banner_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('hero_banner_subjudul', 'Sub Judul', 'trim|required');
		

		if ($this->form_validation->run()) {
			$hero_banner_hero_banner_background_uuid = $this->input->post('hero_banner_hero_banner_background_uuid');
			$hero_banner_hero_banner_background_name = $this->input->post('hero_banner_hero_banner_background_name');
		
			$save_data = [
				'hero_banner_judul' => $this->input->post('hero_banner_judul'),
				'hero_banner_subjudul' => $this->input->post('hero_banner_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/hero_banner/')) {
				mkdir(FCPATH . '/uploads/hero_banner/');
			}

			if (!empty($hero_banner_hero_banner_background_name)) {
				$hero_banner_hero_banner_background_name_copy = date('YmdHis') . '-' . $hero_banner_hero_banner_background_name;

				rename(FCPATH . 'uploads/tmp/' . $hero_banner_hero_banner_background_uuid . '/' . $hero_banner_hero_banner_background_name, 
						FCPATH . 'uploads/hero_banner/' . $hero_banner_hero_banner_background_name_copy);

				if (!is_file(FCPATH . '/uploads/hero_banner/' . $hero_banner_hero_banner_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['hero_banner_background'] = $hero_banner_hero_banner_background_name_copy;
			}
		
			
			$save_hero_banner = $this->model_hero_banner->store($save_data);
            

			if ($save_hero_banner) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_hero_banner;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/hero_banner/edit/' . $save_hero_banner, 'Edit Hero Banner'),
						anchor('administrator/hero_banner', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/hero_banner/edit/' . $save_hero_banner, 'Edit Hero Banner')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/hero_banner');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/hero_banner');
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
	* Update view Hero Banners
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('hero_banner_update');

		$this->data['hero_banner'] = $this->model_hero_banner->find($id);

		$this->template->title('Hero Banner Update');
		$this->render('backend/standart/administrator/hero_banner/hero_banner_update', $this->data);
	}

	/**
	* Update Hero Banners
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('hero_banner_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('hero_banner_hero_banner_background_name', 'Background', 'trim|required');
		$this->form_validation->set_rules('hero_banner_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('hero_banner_subjudul', 'Sub Judul', 'trim|required');
		
		if ($this->form_validation->run()) {
			$hero_banner_hero_banner_background_uuid = $this->input->post('hero_banner_hero_banner_background_uuid');
			$hero_banner_hero_banner_background_name = $this->input->post('hero_banner_hero_banner_background_name');
		
			$save_data = [
				'hero_banner_judul' => $this->input->post('hero_banner_judul'),
				'hero_banner_subjudul' => $this->input->post('hero_banner_subjudul'),
			];

			if (!is_dir(FCPATH . '/uploads/hero_banner/')) {
				mkdir(FCPATH . '/uploads/hero_banner/');
			}

			if (!empty($hero_banner_hero_banner_background_uuid)) {
				$hero_banner_hero_banner_background_name_copy = date('YmdHis') . '-' . $hero_banner_hero_banner_background_name;

				rename(FCPATH . 'uploads/tmp/' . $hero_banner_hero_banner_background_uuid . '/' . $hero_banner_hero_banner_background_name, 
						FCPATH . 'uploads/hero_banner/' . $hero_banner_hero_banner_background_name_copy);

				if (!is_file(FCPATH . '/uploads/hero_banner/' . $hero_banner_hero_banner_background_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['hero_banner_background'] = $hero_banner_hero_banner_background_name_copy;
			}
		
			
			$save_hero_banner = $this->model_hero_banner->change($id, $save_data);

			if ($save_hero_banner) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/hero_banner', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/hero_banner');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/hero_banner');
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
	* delete Hero Banners
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('hero_banner_delete');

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
            set_message(cclang('has_been_deleted', 'hero_banner'), 'success');
        } else {
            set_message(cclang('error_delete', 'hero_banner'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Hero Banners
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('hero_banner_view');

		$this->data['hero_banner'] = $this->model_hero_banner->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Hero Banner Detail');
		$this->render('backend/standart/administrator/hero_banner/hero_banner_view', $this->data);
	}
	
	/**
	* delete Hero Banners
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$hero_banner = $this->model_hero_banner->find($id);

		if (!empty($hero_banner->hero_banner_background)) {
			$path = FCPATH . '/uploads/hero_banner/' . $hero_banner->hero_banner_background;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_hero_banner->remove($id);
	}
	
	/**
	* Upload Image Hero Banner	* 
	* @return JSON
	*/
	public function upload_hero_banner_background_file()
	{
		if (!$this->is_allowed('hero_banner_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'hero_banner',
		]);
	}

	/**
	* Delete Image Hero Banner	* 
	* @return JSON
	*/
	public function delete_hero_banner_background_file($uuid)
	{
		if (!$this->is_allowed('hero_banner_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'hero_banner_background', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'hero_banner',
            'primary_key'       => 'hero_banner_id',
            'upload_path'       => 'uploads/hero_banner/'
        ]);
	}

	/**
	* Get Image Hero Banner	* 
	* @return JSON
	*/
	public function get_hero_banner_background_file($id)
	{
		if (!$this->is_allowed('hero_banner_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$hero_banner = $this->model_hero_banner->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'hero_banner_background', 
            'table_name'        => 'hero_banner',
            'primary_key'       => 'hero_banner_id',
            'upload_path'       => 'uploads/hero_banner/',
            'delete_endpoint'   => 'administrator/hero_banner/delete_hero_banner_background_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('hero_banner_export');

		$this->model_hero_banner->export('hero_banner', 'hero_banner');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('hero_banner_export');

		$this->model_hero_banner->pdf('hero_banner', 'hero_banner');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('hero_banner_export');

		$table = $title = 'hero_banner';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_hero_banner->find($id);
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


/* End of file hero_banner.php */
/* Location: ./application/controllers/administrator/Hero Banner.php */