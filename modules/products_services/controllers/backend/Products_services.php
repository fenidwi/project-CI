<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Products Services Controller
*| --------------------------------------------------------------------------
*| Products Services site
*|
*/
class Products_services extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_products_services');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Products Servicess
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('products_services_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['products_servicess'] = $this->model_products_services->get($filter, $field, $this->limit_page, $offset);
		$this->data['products_services_counts'] = $this->model_products_services->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/products_services/index/',
			'total_rows'   => $this->model_products_services->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Products And Services List');
		$this->render('backend/standart/administrator/products_services/products_services_list', $this->data);
	}
	
	/**
	* Add new products_servicess
	*
	*/
	public function add()
	{
		$this->is_allowed('products_services_add');

		$this->template->title('Products And Services New');
		$this->render('backend/standart/administrator/products_services/products_services_add', $this->data);
	}

	/**
	* Add New Products Servicess
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('products_services_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('products_services_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('products_services_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('products_services_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('products_services_pict1_teks', 'Nama Gambar 1', 'trim|required');
		$this->form_validation->set_rules('products_services_product_services_pict1_name', 'Gambar1', 'trim|required');
		$this->form_validation->set_rules('products_services_pict2_teks', 'Nama Gambar 2', 'trim|required');
		$this->form_validation->set_rules('products_services_products_services_pict2_name', 'Gambar 2', 'trim|required');
		$this->form_validation->set_rules('products_services_products_services_pict3_name', 'Gambar 3', 'trim|required');
		$this->form_validation->set_rules('products_services_button1_teks', 'Nama Button 1', 'trim|required');
		$this->form_validation->set_rules('products_services_button1_link', 'Link Button 1', 'trim|required');
		$this->form_validation->set_rules('products_services_button2_teks', 'Nama Button 2', 'trim|required');
		$this->form_validation->set_rules('products_services_button2_link', 'Link Button 2', 'trim|required');
		

		if ($this->form_validation->run()) {
			$products_services_product_services_pict1_uuid = $this->input->post('products_services_product_services_pict1_uuid');
			$products_services_product_services_pict1_name = $this->input->post('products_services_product_services_pict1_name');
			$products_services_products_services_pict2_uuid = $this->input->post('products_services_products_services_pict2_uuid');
			$products_services_products_services_pict2_name = $this->input->post('products_services_products_services_pict2_name');
			$products_services_products_services_pict3_uuid = $this->input->post('products_services_products_services_pict3_uuid');
			$products_services_products_services_pict3_name = $this->input->post('products_services_products_services_pict3_name');
		
			$save_data = [
				'products_services_judul' => $this->input->post('products_services_judul'),
				'products_services_subjudul' => $this->input->post('products_services_subjudul'),
				'products_services_desk' => $this->input->post('products_services_desk'),
				'products_services_pict1_teks' => $this->input->post('products_services_pict1_teks'),
				'products_services_pict2_teks' => $this->input->post('products_services_pict2_teks'),
				'products_services_button1_teks' => $this->input->post('products_services_button1_teks'),
				'products_services_button1_link' => $this->input->post('products_services_button1_link'),
				'products_services_button2_teks' => $this->input->post('products_services_button2_teks'),
				'products_services_button2_link' => $this->input->post('products_services_button2_link'),
			];

			if (!is_dir(FCPATH . '/uploads/products_services/')) {
				mkdir(FCPATH . '/uploads/products_services/');
			}

			if (!empty($products_services_product_services_pict1_name)) {
				$products_services_product_services_pict1_name_copy = date('YmdHis') . '-' . $products_services_product_services_pict1_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_product_services_pict1_uuid . '/' . $products_services_product_services_pict1_name, 
						FCPATH . 'uploads/products_services/' . $products_services_product_services_pict1_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_product_services_pict1_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['product_services_pict1'] = $products_services_product_services_pict1_name_copy;
			}
		
			if (!empty($products_services_products_services_pict2_name)) {
				$products_services_products_services_pict2_name_copy = date('YmdHis') . '-' . $products_services_products_services_pict2_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_products_services_pict2_uuid . '/' . $products_services_products_services_pict2_name, 
						FCPATH . 'uploads/products_services/' . $products_services_products_services_pict2_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_products_services_pict2_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['products_services_pict2'] = $products_services_products_services_pict2_name_copy;
			}
		
			if (!empty($products_services_products_services_pict3_name)) {
				$products_services_products_services_pict3_name_copy = date('YmdHis') . '-' . $products_services_products_services_pict3_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_products_services_pict3_uuid . '/' . $products_services_products_services_pict3_name, 
						FCPATH . 'uploads/products_services/' . $products_services_products_services_pict3_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_products_services_pict3_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['products_services_pict3'] = $products_services_products_services_pict3_name_copy;
			}
		
			
			$save_products_services = $this->model_products_services->store($save_data);
            

			if ($save_products_services) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_products_services;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/products_services/edit/' . $save_products_services, 'Edit Products Services'),
						anchor('administrator/products_services', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/products_services/edit/' . $save_products_services, 'Edit Products Services')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/products_services');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/products_services');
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
	* Update view Products Servicess
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('products_services_update');

		$this->data['products_services'] = $this->model_products_services->find($id);

		$this->template->title('Products And Services Update');
		$this->render('backend/standart/administrator/products_services/products_services_update', $this->data);
	}

	/**
	* Update Products Servicess
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('products_services_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('products_services_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('products_services_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('products_services_desk', 'Deskripsi', 'trim|required');
		$this->form_validation->set_rules('products_services_pict1_teks', 'Nama Gambar 1', 'trim|required');
		$this->form_validation->set_rules('products_services_product_services_pict1_name', 'Gambar1', 'trim|required');
		$this->form_validation->set_rules('products_services_pict2_teks', 'Nama Gambar 2', 'trim|required');
		$this->form_validation->set_rules('products_services_products_services_pict2_name', 'Gambar 2', 'trim|required');
		$this->form_validation->set_rules('products_services_products_services_pict3_name', 'Gambar 3', 'trim|required');
		$this->form_validation->set_rules('products_services_button1_teks', 'Nama Button 1', 'trim|required');
		$this->form_validation->set_rules('products_services_button1_link', 'Link Button 1', 'trim|required');
		$this->form_validation->set_rules('products_services_button2_teks', 'Nama Button 2', 'trim|required');
		$this->form_validation->set_rules('products_services_button2_link', 'Link Button 2', 'trim|required');
		
		if ($this->form_validation->run()) {
			$products_services_product_services_pict1_uuid = $this->input->post('products_services_product_services_pict1_uuid');
			$products_services_product_services_pict1_name = $this->input->post('products_services_product_services_pict1_name');
			$products_services_products_services_pict2_uuid = $this->input->post('products_services_products_services_pict2_uuid');
			$products_services_products_services_pict2_name = $this->input->post('products_services_products_services_pict2_name');
			$products_services_products_services_pict3_uuid = $this->input->post('products_services_products_services_pict3_uuid');
			$products_services_products_services_pict3_name = $this->input->post('products_services_products_services_pict3_name');
		
			$save_data = [
				'products_services_judul' => $this->input->post('products_services_judul'),
				'products_services_subjudul' => $this->input->post('products_services_subjudul'),
				'products_services_desk' => $this->input->post('products_services_desk'),
				'products_services_pict1_teks' => $this->input->post('products_services_pict1_teks'),
				'products_services_pict2_teks' => $this->input->post('products_services_pict2_teks'),
				'products_services_button1_teks' => $this->input->post('products_services_button1_teks'),
				'products_services_button1_link' => $this->input->post('products_services_button1_link'),
				'products_services_button2_teks' => $this->input->post('products_services_button2_teks'),
				'products_services_button2_link' => $this->input->post('products_services_button2_link'),
			];

			if (!is_dir(FCPATH . '/uploads/products_services/')) {
				mkdir(FCPATH . '/uploads/products_services/');
			}

			if (!empty($products_services_product_services_pict1_uuid)) {
				$products_services_product_services_pict1_name_copy = date('YmdHis') . '-' . $products_services_product_services_pict1_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_product_services_pict1_uuid . '/' . $products_services_product_services_pict1_name, 
						FCPATH . 'uploads/products_services/' . $products_services_product_services_pict1_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_product_services_pict1_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['product_services_pict1'] = $products_services_product_services_pict1_name_copy;
			}
		
			if (!empty($products_services_products_services_pict2_uuid)) {
				$products_services_products_services_pict2_name_copy = date('YmdHis') . '-' . $products_services_products_services_pict2_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_products_services_pict2_uuid . '/' . $products_services_products_services_pict2_name, 
						FCPATH . 'uploads/products_services/' . $products_services_products_services_pict2_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_products_services_pict2_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['products_services_pict2'] = $products_services_products_services_pict2_name_copy;
			}
		
			if (!empty($products_services_products_services_pict3_uuid)) {
				$products_services_products_services_pict3_name_copy = date('YmdHis') . '-' . $products_services_products_services_pict3_name;

				rename(FCPATH . 'uploads/tmp/' . $products_services_products_services_pict3_uuid . '/' . $products_services_products_services_pict3_name, 
						FCPATH . 'uploads/products_services/' . $products_services_products_services_pict3_name_copy);

				if (!is_file(FCPATH . '/uploads/products_services/' . $products_services_products_services_pict3_name_copy)) {
					echo json_encode([
						'success' => false,
						'message' => 'Error uploading file'
						]);
					exit;
				}

				$save_data['products_services_pict3'] = $products_services_products_services_pict3_name_copy;
			}
		
			
			$save_products_services = $this->model_products_services->change($id, $save_data);

			if ($save_products_services) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/products_services', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/products_services');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/products_services');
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
	* delete Products Servicess
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('products_services_delete');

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
            set_message(cclang('has_been_deleted', 'products_services'), 'success');
        } else {
            set_message(cclang('error_delete', 'products_services'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Products Servicess
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('products_services_view');

		$this->data['products_services'] = $this->model_products_services->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Products And Services Detail');
		$this->render('backend/standart/administrator/products_services/products_services_view', $this->data);
	}
	
	/**
	* delete Products Servicess
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$products_services = $this->model_products_services->find($id);

		if (!empty($products_services->product_services_pict1)) {
			$path = FCPATH . '/uploads/products_services/' . $products_services->product_services_pict1;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		if (!empty($products_services->products_services_pict2)) {
			$path = FCPATH . '/uploads/products_services/' . $products_services->products_services_pict2;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		if (!empty($products_services->products_services_pict3)) {
			$path = FCPATH . '/uploads/products_services/' . $products_services->products_services_pict3;

			if (is_file($path)) {
				$delete_file = unlink($path);
			}
		}
		
		
		return $this->model_products_services->remove($id);
	}
	
	/**
	* Upload Image Products Services	* 
	* @return JSON
	*/
	public function upload_product_services_pict1_file()
	{
		if (!$this->is_allowed('products_services_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'products_services',
		]);
	}

	/**
	* Delete Image Products Services	* 
	* @return JSON
	*/
	public function delete_product_services_pict1_file($uuid)
	{
		if (!$this->is_allowed('products_services_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'product_services_pict1', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/'
        ]);
	}

	/**
	* Get Image Products Services	* 
	* @return JSON
	*/
	public function get_product_services_pict1_file($id)
	{
		if (!$this->is_allowed('products_services_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$products_services = $this->model_products_services->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'product_services_pict1', 
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/',
            'delete_endpoint'   => 'administrator/products_services/delete_product_services_pict1_file'
        ]);
	}
	
	/**
	* Upload Image Products Services	* 
	* @return JSON
	*/
	public function upload_products_services_pict2_file()
	{
		if (!$this->is_allowed('products_services_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'products_services',
		]);
	}

	/**
	* Delete Image Products Services	* 
	* @return JSON
	*/
	public function delete_products_services_pict2_file($uuid)
	{
		if (!$this->is_allowed('products_services_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'products_services_pict2', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/'
        ]);
	}

	/**
	* Get Image Products Services	* 
	* @return JSON
	*/
	public function get_products_services_pict2_file($id)
	{
		if (!$this->is_allowed('products_services_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$products_services = $this->model_products_services->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'products_services_pict2', 
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/',
            'delete_endpoint'   => 'administrator/products_services/delete_products_services_pict2_file'
        ]);
	}
	
	/**
	* Upload Image Products Services	* 
	* @return JSON
	*/
	public function upload_products_services_pict3_file()
	{
		if (!$this->is_allowed('products_services_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$uuid = $this->input->post('qquuid');

		echo $this->upload_file([
			'uuid' 		 	=> $uuid,
			'table_name' 	=> 'products_services',
		]);
	}

	/**
	* Delete Image Products Services	* 
	* @return JSON
	*/
	public function delete_products_services_pict3_file($uuid)
	{
		if (!$this->is_allowed('products_services_delete', false)) {
			echo json_encode([
				'success' => false,
				'error' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		echo $this->delete_file([
            'uuid'              => $uuid, 
            'delete_by'         => $this->input->get('by'), 
            'field_name'        => 'products_services_pict3', 
            'upload_path_tmp'   => './uploads/tmp/',
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/'
        ]);
	}

	/**
	* Get Image Products Services	* 
	* @return JSON
	*/
	public function get_products_services_pict3_file($id)
	{
		if (!$this->is_allowed('products_services_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => 'Image not loaded, you do not have permission to access'
				]);
			exit;
		}

		$products_services = $this->model_products_services->find($id);

		echo $this->get_file([
            'uuid'              => $id, 
            'delete_by'         => 'id', 
            'field_name'        => 'products_services_pict3', 
            'table_name'        => 'products_services',
            'primary_key'       => 'products_services_id',
            'upload_path'       => 'uploads/products_services/',
            'delete_endpoint'   => 'administrator/products_services/delete_products_services_pict3_file'
        ]);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('products_services_export');

		$this->model_products_services->export('products_services', 'products_services');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('products_services_export');

		$this->model_products_services->pdf('products_services', 'products_services');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('products_services_export');

		$table = $title = 'products_services';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_products_services->find($id);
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


/* End of file products_services.php */
/* Location: ./application/controllers/administrator/Products Services.php */