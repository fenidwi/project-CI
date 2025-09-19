<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Footer Aboutus Controller
*| --------------------------------------------------------------------------
*| Footer Aboutus site
*|
*/
class Footer_aboutus extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_footer_aboutus');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Footer Aboutuss
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('footer_aboutus_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['footer_aboutuss'] = $this->model_footer_aboutus->get($filter, $field, $this->limit_page, $offset);
		$this->data['footer_aboutus_counts'] = $this->model_footer_aboutus->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/footer_aboutus/index/',
			'total_rows'   => $this->model_footer_aboutus->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('About Us Footer List');
		$this->render('backend/standart/administrator/footer_aboutus/footer_aboutus_list', $this->data);
	}
	
	/**
	* Add new footer_aboutuss
	*
	*/
	public function add()
	{
		$this->is_allowed('footer_aboutus_add');

		$this->template->title('About Us Footer New');
		$this->render('backend/standart/administrator/footer_aboutus/footer_aboutus_add', $this->data);
	}

	/**
	* Add New Footer Aboutuss
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('footer_aboutus_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('footer_aboutus_footer_aboutus_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_fitur', 'Fitur', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_product', 'Product', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_resourse', 'Resourse', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_notelp', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_email', 'Email Support', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_waktu', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_hakcipta', 'Hak Cipta', 'trim|required');
		

		if ($this->form_validation->run()) {
			$footer_aboutus_footer_aboutus_icon_uuid = $this->input->post('footer_aboutus_footer_aboutus_icon_uuid');
			$footer_aboutus_footer_aboutus_icon_name = $this->input->post('footer_aboutus_footer_aboutus_icon_name');
		
			$save_data = [
				'footer_aboutus_desk' => $this->input->post('footer_aboutus_desk'),
				'footer_aboutus_fitur' => $this->input->post('footer_aboutus_fitur'),
				'footer_aboutus_product' => $this->input->post('footer_aboutus_product'),
				'footer_aboutus_resourse' => $this->input->post('footer_aboutus_resourse'),
				'footer_aboutus_notelp' => $this->input->post('footer_aboutus_notelp'),
				'footer_aboutus_email' => $this->input->post('footer_aboutus_email'),
				'footer_aboutus_waktu' => $this->input->post('footer_aboutus_waktu'),
				'footer_aboutus_hakcipta' => $this->input->post('footer_aboutus_hakcipta'),
			];

			if (!is_dir(FCPATH . '/uploads/footer_aboutus/')) {
				mkdir(FCPATH . '/uploads/footer_aboutus/');
			}

			if (!empty($footer_aboutus_footer_aboutus_icon_name)) {
				$footer_aboutus_footer_aboutus_icon_name_copy = date('YmdHis') . '-' . $footer_aboutus_footer_aboutus_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $footer_aboutus_footer_aboutus_icon_uuid . '/' . $footer_aboutus_footer_aboutus_icon_name, 
						FCPATH . 'uploads/footer_aboutus/' . $footer_aboutus_footer_aboutus_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/footer_aboutus/' . $footer_aboutus_footer_aboutus_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['footer_aboutus_icon'] = $footer_aboutus_footer_aboutus_icon_name_copy;
			}
		
			
			$save_footer_aboutus = $this->model_footer_aboutus->store($save_data);
            

			if ($save_footer_aboutus) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_footer_aboutus;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/footer_aboutus/edit/' . $save_footer_aboutus, 'Edit Footer Aboutus'),
						anchor('administrator/footer_aboutus', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/footer_aboutus/edit/' . $save_footer_aboutus, 'Edit Footer Aboutus')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/footer_aboutus');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/footer_aboutus');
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
	* Update view Footer Aboutuss
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('footer_aboutus_update');

		$this->data['footer_aboutus'] = $this->model_footer_aboutus->find($id);

		$this->template->title('About Us Footer Update');
		$this->render('backend/standart/administrator/footer_aboutus/footer_aboutus_update', $this->data);
	}

	/**
	* Update Footer Aboutuss
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('footer_aboutus_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('footer_aboutus_footer_aboutus_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_fitur', 'Fitur', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_product', 'Product', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_resourse', 'Resourse', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_notelp', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_email', 'Email Support', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_waktu', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_aboutus_hakcipta', 'Hak Cipta', 'trim|required');
		
		if ($this->form_validation->run()) {
			$footer_aboutus_footer_aboutus_icon_uuid = $this->input->post('footer_aboutus_footer_aboutus_icon_uuid');
			$footer_aboutus_footer_aboutus_icon_name = $this->input->post('footer_aboutus_footer_aboutus_icon_name');
		
			$save_data = [
				'footer_aboutus_desk' => $this->input->post('footer_aboutus_desk'),
				'footer_aboutus_fitur' => $this->input->post('footer_aboutus_fitur'),
				'footer_aboutus_product' => $this->input->post('footer_aboutus_product'),
				'footer_aboutus_resourse' => $this->input->post('footer_aboutus_resourse'),
				'footer_aboutus_notelp' => $this->input->post('footer_aboutus_notelp'),
				'footer_aboutus_email' => $this->input->post('footer_aboutus_email'),
				'footer_aboutus_waktu' => $this->input->post('footer_aboutus_waktu'),
				'footer_aboutus_hakcipta' => $this->input->post('footer_aboutus_hakcipta'),
			];

			if (!is_dir(FCPATH . '/uploads/footer_aboutus/')) {
				mkdir(FCPATH . '/uploads/footer_aboutus/');
			}

			if (!empty($footer_aboutus_footer_aboutus_icon_uuid)) {
				$footer_aboutus_footer_aboutus_icon_name_copy = date('YmdHis') . '-' . $footer_aboutus_footer_aboutus_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $footer_aboutus_footer_aboutus_icon_uuid . '/' . $footer_aboutus_footer_aboutus_icon_name, 
						FCPATH . 'uploads/footer_aboutus/' . $footer_aboutus_footer_aboutus_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/footer_aboutus/' . $footer_aboutus_footer_aboutus_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['footer_aboutus_icon'] = $footer_aboutus_footer_aboutus_icon_name_copy;
			}
		
			
			$save_footer_aboutus = $this->model_footer_aboutus->change($id, $save_data);

			if ($save_footer_aboutus) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/footer_aboutus', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/footer_aboutus');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/footer_aboutus');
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
	* delete Footer Aboutuss
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('footer_aboutus_delete');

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
            set_message(cclang('has_been_deleted', 'footer_aboutus'), 'success');
        } else {
            set_message(cclang('error_delete', 'footer_aboutus'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Footer Aboutuss
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('footer_aboutus_view');

		$this->data['footer_aboutus'] = $this->model_footer_aboutus->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('About Us Footer Detail');
		$this->render('backend/standart/administrator/footer_aboutus/footer_aboutus_view', $this->data);
	}
	
	/**
	* delete Footer Aboutuss
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$footer_aboutus = $this->model_footer_aboutus->find($id);

		if (!empty($footer_aboutus->footer_aboutus_icon)) {
			$path = FCPATH . '/uploads/footer_aboutus/' . $footer_aboutus->footer_aboutus_icon;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_footer_aboutus->remove($id);
	}
	
	/**
	* Upload Image Footer Aboutus	* 
	* @return JSON
	*/
	public function upload_footer_aboutus_icon_file()
	{
		if (!$this->is_allowed('footer_aboutus_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'footer_aboutus',
		]);
	}

	/**
	* Delete Image Footer Aboutus	* 
	* @return JSON
	*/
	public function delete_footer_aboutus_icon_file($uuid)
	{
		if (!$this->is_allowed('footer_aboutus_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'footer_aboutus_icon', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'footer_aboutus',
            'primary_key'       => 'footer_aboutus_id',
            'upload_path'       => 'uploads/footer_aboutus/'
        ]);
	}

	/**
	* Get Image Footer Aboutus	* 
	* @return JSON
	*/
	public function get_footer_aboutus_icon_file($id)
	{
		if (!$this->is_allowed('footer_aboutus_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$footer_aboutus = $this->model_footer_aboutus->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'footer_aboutus_icon', 
            'table_name'        => 'footer_aboutus',
            'primary_key'       => 'footer_aboutus_id',
            'upload_path'       => 'uploads/footer_aboutus/',
            'delete_endpoint'   => 'administrator/footer_aboutus/delete_footer_aboutus_icon_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('footer_aboutus_export');

		$this->model_footer_aboutus->export('footer_aboutus', 'footer_aboutus');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('footer_aboutus_export');

		$this->model_footer_aboutus->pdf('footer_aboutus', 'footer_aboutus');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('footer_aboutus_export');

		$table = $title = 'footer_aboutus';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_footer_aboutus->find($id);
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


/* End of file footer_aboutus.php */
/* Location: ./application/controllers/administrator/Footer Aboutus.php */