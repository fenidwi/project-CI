<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Testimonial Person Controller
*| --------------------------------------------------------------------------
*| Testimonial Person site
*|
*/
class Testimonial_person extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_testimonial_person');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Testimonial Persons
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('testimonial_person_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['testimonial_persons'] = $this->model_testimonial_person->get($filter, $field, $this->limit_page, $offset);
		$this->data['testimonial_person_counts'] = $this->model_testimonial_person->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/testimonial_person/index/',
			'total_rows'   => $this->model_testimonial_person->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Apa Kata Mereka List');
		$this->render('backend/standart/administrator/testimonial_person/testimonial_person_list', $this->data);
	}
	
	/**
	* Add new testimonial_persons
	*
	*/
	public function add()
	{
		$this->is_allowed('testimonial_person_add');

		$this->template->title('Apa Kata Mereka New');
		$this->render('backend/standart/administrator/testimonial_person/testimonial_person_add', $this->data);
	}

	/**
	* Add New Testimonial Persons
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('testimonial_person_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('testimonial_person_no', 'No Item', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_testimonial_person_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_testimonial_person_foto_name', 'Foto', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_jabatan', 'Jabatan', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_pesan', 'Pesan', 'trim|required');
		

		if ($this->form_validation->run()) {
			$testimonial_person_testimonial_person_icon_uuid = $this->input->post('testimonial_person_testimonial_person_icon_uuid');
			$testimonial_person_testimonial_person_icon_name = $this->input->post('testimonial_person_testimonial_person_icon_name');
			$testimonial_person_testimonial_person_foto_uuid = $this->input->post('testimonial_person_testimonial_person_foto_uuid');
			$testimonial_person_testimonial_person_foto_name = $this->input->post('testimonial_person_testimonial_person_foto_name');
		
			$save_data = [
				'testimonial_person_no' => $this->input->post('testimonial_person_no'),
				'testimonial_person_nama' => $this->input->post('testimonial_person_nama'),
				'testimonial_person_jabatan' => $this->input->post('testimonial_person_jabatan'),
				'testimonial_person_pesan' => $this->input->post('testimonial_person_pesan'),
			];

			if (!is_dir(FCPATH . '/uploads/testimonial_person/')) {
				mkdir(FCPATH . '/uploads/testimonial_person/');
			}

			if (!empty($testimonial_person_testimonial_person_icon_name)) {
				$testimonial_person_testimonial_person_icon_name_copy = date('YmdHis') . '-' . $testimonial_person_testimonial_person_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $testimonial_person_testimonial_person_icon_uuid . '/' . $testimonial_person_testimonial_person_icon_name, 
						FCPATH . 'uploads/testimonial_person/' . $testimonial_person_testimonial_person_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/testimonial_person/' . $testimonial_person_testimonial_person_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['testimonial_person_icon'] = $testimonial_person_testimonial_person_icon_name_copy;
			}
		
			if (!empty($testimonial_person_testimonial_person_foto_name)) {
				$testimonial_person_testimonial_person_foto_name_copy = date('YmdHis') . '-' . $testimonial_person_testimonial_person_foto_name;

				rename(FCPATH . 'uploads/tmp/' . $testimonial_person_testimonial_person_foto_uuid . '/' . $testimonial_person_testimonial_person_foto_name, 
						FCPATH . 'uploads/testimonial_person/' . $testimonial_person_testimonial_person_foto_name_copy);

				if (!is_file(FCPATH . '/uploads/testimonial_person/' . $testimonial_person_testimonial_person_foto_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['testimonial_person_foto'] = $testimonial_person_testimonial_person_foto_name_copy;
			}
		
			
			$save_testimonial_person = $this->model_testimonial_person->store($save_data);
            

			if ($save_testimonial_person) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_testimonial_person;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/testimonial_person/edit/' . $save_testimonial_person, 'Edit Testimonial Person'),
						anchor('administrator/testimonial_person', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/testimonial_person/edit/' . $save_testimonial_person, 'Edit Testimonial Person')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/testimonial_person');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/testimonial_person');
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
	* Update view Testimonial Persons
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('testimonial_person_update');

		$this->data['testimonial_person'] = $this->model_testimonial_person->find($id);

		$this->template->title('Apa Kata Mereka Update');
		$this->render('backend/standart/administrator/testimonial_person/testimonial_person_update', $this->data);
	}

	/**
	* Update Testimonial Persons
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('testimonial_person_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('testimonial_person_no', 'No Item', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_testimonial_person_icon_name', 'Icon', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_testimonial_person_foto_name', 'Foto', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_nama', 'Nama', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_jabatan', 'Jabatan', 'trim|required');
		$this->form_validation->set_rules('testimonial_person_pesan', 'Pesan', 'trim|required');
		
		if ($this->form_validation->run()) {
			$testimonial_person_testimonial_person_icon_uuid = $this->input->post('testimonial_person_testimonial_person_icon_uuid');
			$testimonial_person_testimonial_person_icon_name = $this->input->post('testimonial_person_testimonial_person_icon_name');
			$testimonial_person_testimonial_person_foto_uuid = $this->input->post('testimonial_person_testimonial_person_foto_uuid');
			$testimonial_person_testimonial_person_foto_name = $this->input->post('testimonial_person_testimonial_person_foto_name');
		
			$save_data = [
				'testimonial_person_no' => $this->input->post('testimonial_person_no'),
				'testimonial_person_nama' => $this->input->post('testimonial_person_nama'),
				'testimonial_person_jabatan' => $this->input->post('testimonial_person_jabatan'),
				'testimonial_person_pesan' => $this->input->post('testimonial_person_pesan'),
			];

			if (!is_dir(FCPATH . '/uploads/testimonial_person/')) {
				mkdir(FCPATH . '/uploads/testimonial_person/');
			}

			if (!empty($testimonial_person_testimonial_person_icon_uuid)) {
				$testimonial_person_testimonial_person_icon_name_copy = date('YmdHis') . '-' . $testimonial_person_testimonial_person_icon_name;

				rename(FCPATH . 'uploads/tmp/' . $testimonial_person_testimonial_person_icon_uuid . '/' . $testimonial_person_testimonial_person_icon_name, 
						FCPATH . 'uploads/testimonial_person/' . $testimonial_person_testimonial_person_icon_name_copy);

				if (!is_file(FCPATH . '/uploads/testimonial_person/' . $testimonial_person_testimonial_person_icon_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['testimonial_person_icon'] = $testimonial_person_testimonial_person_icon_name_copy;
			}
		
			if (!empty($testimonial_person_testimonial_person_foto_uuid)) {
				$testimonial_person_testimonial_person_foto_name_copy = date('YmdHis') . '-' . $testimonial_person_testimonial_person_foto_name;

				rename(FCPATH . 'uploads/tmp/' . $testimonial_person_testimonial_person_foto_uuid . '/' . $testimonial_person_testimonial_person_foto_name, 
						FCPATH . 'uploads/testimonial_person/' . $testimonial_person_testimonial_person_foto_name_copy);

				if (!is_file(FCPATH . '/uploads/testimonial_person/' . $testimonial_person_testimonial_person_foto_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['testimonial_person_foto'] = $testimonial_person_testimonial_person_foto_name_copy;
			}
		
			
			$save_testimonial_person = $this->model_testimonial_person->change($id, $save_data);

			if ($save_testimonial_person) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/testimonial_person', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/testimonial_person');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/testimonial_person');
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
	* delete Testimonial Persons
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('testimonial_person_delete');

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
            set_message(cclang('has_been_deleted', 'testimonial_person'), 'success');
        } else {
            set_message(cclang('error_delete', 'testimonial_person'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Testimonial Persons
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('testimonial_person_view');

		$this->data['testimonial_person'] = $this->model_testimonial_person->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Apa Kata Mereka Detail');
		$this->render('backend/standart/administrator/testimonial_person/testimonial_person_view', $this->data);
	}
	
	/**
	* delete Testimonial Persons
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$testimonial_person = $this->model_testimonial_person->find($id);

		if (!empty($testimonial_person->testimonial_person_icon)) {
			$path = FCPATH . '/uploads/testimonial_person/' . $testimonial_person->testimonial_person_icon;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		if (!empty($testimonial_person->testimonial_person_foto)) {
			$path = FCPATH . '/uploads/testimonial_person/' . $testimonial_person->testimonial_person_foto;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_testimonial_person->remove($id);
	}
	
	/**
	* Upload Image Testimonial Person	* 
	* @return JSON
	*/
	public function upload_testimonial_person_icon_file()
	{
		if (!$this->is_allowed('testimonial_person_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'testimonial_person',
		]);
	}

	/**
	* Delete Image Testimonial Person	* 
	* @return JSON
	*/
	public function delete_testimonial_person_icon_file($uuid)
	{
		if (!$this->is_allowed('testimonial_person_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'testimonial_person_icon', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'testimonial_person',
            'primary_key'       => 'testimonial_person_id',
            'upload_path'       => 'uploads/testimonial_person/'
        ]);
	}

	/**
	* Get Image Testimonial Person	* 
	* @return JSON
	*/
	public function get_testimonial_person_icon_file($id)
	{
		if (!$this->is_allowed('testimonial_person_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$testimonial_person = $this->model_testimonial_person->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'testimonial_person_icon', 
            'table_name'        => 'testimonial_person',
            'primary_key'       => 'testimonial_person_id',
            'upload_path'       => 'uploads/testimonial_person/',
            'delete_endpoint'   => 'administrator/testimonial_person/delete_testimonial_person_icon_file'
        ]);
	}
	
	/**
	* Upload Image Testimonial Person	* 
	* @return JSON
	*/
	public function upload_testimonial_person_foto_file()
	{
		if (!$this->is_allowed('testimonial_person_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'testimonial_person',
		]);
	}

	/**
	* Delete Image Testimonial Person	* 
	* @return JSON
	*/
	public function delete_testimonial_person_foto_file($uuid)
	{
		if (!$this->is_allowed('testimonial_person_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'testimonial_person_foto', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'testimonial_person',
            'primary_key'       => 'testimonial_person_id',
            'upload_path'       => 'uploads/testimonial_person/'
        ]);
	}

	/**
	* Get Image Testimonial Person	* 
	* @return JSON
	*/
	public function get_testimonial_person_foto_file($id)
	{
		if (!$this->is_allowed('testimonial_person_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$testimonial_person = $this->model_testimonial_person->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'testimonial_person_foto', 
            'table_name'        => 'testimonial_person',
            'primary_key'       => 'testimonial_person_id',
            'upload_path'       => 'uploads/testimonial_person/',
            'delete_endpoint'   => 'administrator/testimonial_person/delete_testimonial_person_foto_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('testimonial_person_export');

		$this->model_testimonial_person->export('testimonial_person', 'testimonial_person');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('testimonial_person_export');

		$this->model_testimonial_person->pdf('testimonial_person', 'testimonial_person');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('testimonial_person_export');

		$table = $title = 'testimonial_person';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_testimonial_person->find($id);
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


/* End of file testimonial_person.php */
/* Location: ./application/controllers/administrator/Testimonial Person.php */