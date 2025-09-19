<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Services Support Item Controller
*| --------------------------------------------------------------------------
*| Services Support Item site
*|
*/
class Services_support_item extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_services_support_item');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Services Support Items
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('services_support_item_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['services_support_items'] = $this->model_services_support_item->get($filter, $field, $this->limit_page, $offset);
		$this->data['services_support_item_counts'] = $this->model_services_support_item->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/services_support_item/index/',
			'total_rows'   => $this->model_services_support_item->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Services Support Item List');
		$this->render('backend/standart/administrator/services_support_item/services_support_item_list', $this->data);
	}
	
	/**
	* Add new services_support_items
	*
	*/
	public function add()
	{
		$this->is_allowed('services_support_item_add');

		$this->template->title('Services Support Item New');
		$this->render('backend/standart/administrator/services_support_item/services_support_item_add', $this->data);
	}

	/**
	* Add New Services Support Items
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('services_support_item_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('services_support_item_nomor', 'Nomor Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_desk', 'Nama Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_button', 'Button Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_button_link', 'Link Button', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'services_support_item_nomor' => $this->input->post('services_support_item_nomor'),
				'services_support_item_desk' => $this->input->post('services_support_item_desk'),
				'services_support_item_button' => $this->input->post('services_support_item_button'),
				'services_support_item_button_link' => $this->input->post('services_support_item_button_link'),
			];

			
			$save_services_support_item = $this->model_services_support_item->store($save_data);
            

			if ($save_services_support_item) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_services_support_item;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/services_support_item/edit/' . $save_services_support_item, 'Edit Services Support Item'),
						anchor('administrator/services_support_item', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/services_support_item/edit/' . $save_services_support_item, 'Edit Services Support Item')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/services_support_item');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/services_support_item');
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
	* Update view Services Support Items
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('services_support_item_update');

		$this->data['services_support_item'] = $this->model_services_support_item->find($id);

		$this->template->title('Services Support Item Update');
		$this->render('backend/standart/administrator/services_support_item/services_support_item_update', $this->data);
	}

	/**
	* Update Services Support Items
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('services_support_item_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('services_support_item_nomor', 'Nomor Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_desk', 'Nama Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_button', 'Button Item', 'trim|required');
		$this->form_validation->set_rules('services_support_item_button_link', 'Link Button', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'services_support_item_nomor' => $this->input->post('services_support_item_nomor'),
				'services_support_item_desk' => $this->input->post('services_support_item_desk'),
				'services_support_item_button' => $this->input->post('services_support_item_button'),
				'services_support_item_button_link' => $this->input->post('services_support_item_button_link'),
			];

			
			$save_services_support_item = $this->model_services_support_item->change($id, $save_data);

			if ($save_services_support_item) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/services_support_item', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/services_support_item');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/services_support_item');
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
	* delete Services Support Items
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('services_support_item_delete');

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
            set_message(cclang('has_been_deleted', 'services_support_item'), 'success');
        } else {
            set_message(cclang('error_delete', 'services_support_item'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Services Support Items
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('services_support_item_view');

		$this->data['services_support_item'] = $this->model_services_support_item->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Services Support Item Detail');
		$this->render('backend/standart/administrator/services_support_item/services_support_item_view', $this->data);
	}
	
	/**
	* delete Services Support Items
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$services_support_item = $this->model_services_support_item->find($id);

		
		
		return $this->model_services_support_item->remove($id);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('services_support_item_export');

		$this->model_services_support_item->export('services_support_item', 'services_support_item');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('services_support_item_export');

		$this->model_services_support_item->pdf('services_support_item', 'services_support_item');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('services_support_item_export');

		$table = $title = 'services_support_item';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_services_support_item->find($id);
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


/* End of file services_support_item.php */
/* Location: ./application/controllers/administrator/Services Support Item.php */