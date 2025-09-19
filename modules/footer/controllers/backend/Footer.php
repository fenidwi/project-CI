<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Footer Controller
*| --------------------------------------------------------------------------
*| Footer site
*|
*/
class Footer extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_footer');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Footers
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('footer_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['footers'] = $this->model_footer->get($filter, $field, $this->limit_page, $offset);
		$this->data['footer_counts'] = $this->model_footer->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/footer/index/',
			'total_rows'   => $this->model_footer->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Footer List');
		$this->render('backend/standart/administrator/footer/footer_list', $this->data);
	}
	
	/**
	* Add new footers
	*
	*/
	public function add()
	{
		$this->is_allowed('footer_add');

		$this->template->title('Footer New');
		$this->render('backend/standart/administrator/footer/footer_add', $this->data);
	}

	/**
	* Add New Footers
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('footer_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('footer_footer_icon_name', 'Icon Logo', 'trim|required');
		$this->form_validation->set_rules('footer_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('footer_fitur', 'Fitur', 'trim|required');
		$this->form_validation->set_rules('footer_product', 'Product', 'trim|required');
		$this->form_validation->set_rules('footer_resourse', 'Resourse', 'trim|required');
		$this->form_validation->set_rules('footer_notelp', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_email', 'Email Support', 'trim|required');
		$this->form_validation->set_rules('footer_operasional', 'Jam Operasional', 'trim|required');
		$this->form_validation->set_rules('footer_hakcipta', 'Hak Cipta', 'trim|required');
		

		if ($this->form_validation->run()) {
			$footer_footer_icon_uuid = $this->input->post('footer_footer_icon_uuid');
			$footer_footer_icon_name = $this->input->post('footer_footer_icon_name');
		
			$save_data = [
				'footer_desk' => $this->input->post('footer_desk'),
				'footer_fitur' => $this->input->post('footer_fitur'),
				'footer_product' => $this->input->post('footer_product'),
				'footer_resourse' => $this->input->post('footer_resourse'),
				'footer_notelp' => $this->input->post('footer_notelp'),
				'footer_email' => $this->input->post('footer_email'),
				'footer_operasional' => $this->input->post('footer_operasional'),
				'footer_hakcipta' => $this->input->post('footer_hakcipta'),
			];

			if (!is_dir(FCPATH . '/uploads/footer/')) {
				mkdir(FCPATH . '/uploads/footer/');
			}

			if (!empty($footer_footer_icon_name)) {
				$footer_footer_icon_name_copy = date('YmdHis') . '-' . $footer_footer_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $footer_footer_icon_uuid . '/' . $footer_footer_icon_name, 
						FCPATH . 'uploads/footer/' . $footer_footer_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/footer/' . $footer_footer_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['footer_icon'] = $footer_footer_icon_name_copy;
			}
		
			
			$save_footer = $this->model_footer->store($save_data);
            

			if ($save_footer) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_footer;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/footer/edit/' . $save_footer, 'Edit Footer'),
						anchor('administrator/footer', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/footer/edit/' . $save_footer, 'Edit Footer')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/footer');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/footer');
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
	* Update view Footers
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('footer_update');

		$this->data['footer'] = $this->model_footer->find($id);

		$this->template->title('Footer Update');
		$this->render('backend/standart/administrator/footer/footer_update', $this->data);
	}

	/**
	* Update Footers
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('footer_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('footer_footer_icon_name', 'Icon Logo', 'trim|required');
		$this->form_validation->set_rules('footer_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('footer_fitur', 'Fitur', 'trim|required');
		$this->form_validation->set_rules('footer_product', 'Product', 'trim|required');
		$this->form_validation->set_rules('footer_resourse', 'Resourse', 'trim|required');
		$this->form_validation->set_rules('footer_notelp', 'Emergency Hotline', 'trim|required');
		$this->form_validation->set_rules('footer_email', 'Email Support', 'trim|required');
		$this->form_validation->set_rules('footer_operasional', 'Jam Operasional', 'trim|required');
		$this->form_validation->set_rules('footer_hakcipta', 'Hak Cipta', 'trim|required');
		
		if ($this->form_validation->run()) {
			$footer_footer_icon_uuid = $this->input->post('footer_footer_icon_uuid');
			$footer_footer_icon_name = $this->input->post('footer_footer_icon_name');
		
			$save_data = [
				'footer_desk' => $this->input->post('footer_desk'),
				'footer_fitur' => $this->input->post('footer_fitur'),
				'footer_product' => $this->input->post('footer_product'),
				'footer_resourse' => $this->input->post('footer_resourse'),
				'footer_notelp' => $this->input->post('footer_notelp'),
				'footer_email' => $this->input->post('footer_email'),
				'footer_operasional' => $this->input->post('footer_operasional'),
				'footer_hakcipta' => $this->input->post('footer_hakcipta'),
			];

			if (!is_dir(FCPATH . '/uploads/footer/')) {
				mkdir(FCPATH . '/uploads/footer/');
			}

			if (!empty($footer_footer_icon_uuid)) {
				$footer_footer_icon_name_copy = date('YmdHis') . '-' . $footer_footer_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $footer_footer_icon_uuid . '/' . $footer_footer_icon_name, 
						FCPATH . 'uploads/footer/' . $footer_footer_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/footer/' . $footer_footer_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['footer_icon'] = $footer_footer_icon_name_copy;
			}
		
			
			$save_footer = $this->model_footer->change($id, $save_data);

			if ($save_footer) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/footer', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/footer');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/footer');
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
	* delete Footers
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('footer_delete');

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
            set_message(cclang('has_been_deleted', 'footer'), 'success');
        } else {
            set_message(cclang('error_delete', 'footer'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Footers
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('footer_view');

		$this->data['footer'] = $this->model_footer->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Footer Detail');
		$this->render('backend/standart/administrator/footer/footer_view', $this->data);
	}
	
	/**
	* delete Footers
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$footer = $this->model_footer->find($id);

		if (!empty($footer->footer_icon)) {
			$path = FCPATH . '/uploads/footer/' . $footer->footer_icon;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_footer->remove($id);
	}
	
	/**
	* Upload Image Footer	* 
	* @return JSON
	*/
	public function upload_footer_icon_file()
	{
		if (!$this->is_allowed('footer_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'footer',
		]);
	}

	/**
	* Delete Image Footer	* 
	* @return JSON
	*/
	public function delete_footer_icon_file($uuid)
	{
		if (!$this->is_allowed('footer_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'footer_icon', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'footer',
            'primary_key'       => 'footer_id',
            'upload_path'       => 'uploads/footer/'
        ]);
	}

	/**
	* Get Image Footer	* 
	* @return JSON
	*/
	public function get_footer_icon_file($id)
	{
		if (!$this->is_allowed('footer_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$footer = $this->model_footer->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'footer_icon', 
            'table_name'        => 'footer',
            'primary_key'       => 'footer_id',
            'upload_path'       => 'uploads/footer/',
            'delete_endpoint'   => 'administrator/footer/delete_footer_icon_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('footer_export');

		$this->model_footer->export('footer', 'footer');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('footer_export');

		$this->model_footer->pdf('footer', 'footer');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('footer_export');

		$table = $title = 'footer';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_footer->find($id);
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


/* End of file footer.php */
/* Location: ./application/controllers/administrator/Footer.php */