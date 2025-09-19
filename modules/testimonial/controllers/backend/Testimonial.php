<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Testimonial Controller
*| --------------------------------------------------------------------------
*| Testimonial site
*|
*/
class Testimonial extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_testimonial');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Testimonials
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('testimonial_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['testimonials'] = $this->model_testimonial->get($filter, $field, $this->limit_page, $offset);
		$this->data['testimonial_counts'] = $this->model_testimonial->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/testimonial/index/',
			'total_rows'   => $this->model_testimonial->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Testimonial List');
		$this->render('backend/standart/administrator/testimonial/testimonial_list', $this->data);
	}
	
	/**
	* Add new testimonials
	*
	*/
	public function add()
	{
		$this->is_allowed('testimonial_add');

		$this->template->title('Testimonial New');
		$this->render('backend/standart/administrator/testimonial/testimonial_add', $this->data);
	}

	/**
	* Add New Testimonials
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('testimonial_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('testimonial_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('testimonial_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('testimonial_desk', 'Deskripsi', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'testimonial_judul' => $this->input->post('testimonial_judul'),
				'testimonial_subjudul' => $this->input->post('testimonial_subjudul'),
				'testimonial_desk' => $this->input->post('testimonial_desk'),
			];

			
			$save_testimonial = $this->model_testimonial->store($save_data);
            

			if ($save_testimonial) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_testimonial;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/testimonial/edit/' . $save_testimonial, 'Edit Testimonial'),
						anchor('administrator/testimonial', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/testimonial/edit/' . $save_testimonial, 'Edit Testimonial')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/testimonial');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/testimonial');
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
	* Update view Testimonials
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('testimonial_update');

		$this->data['testimonial'] = $this->model_testimonial->find($id);

		$this->template->title('Testimonial Update');
		$this->render('backend/standart/administrator/testimonial/testimonial_update', $this->data);
	}

	/**
	* Update Testimonials
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('testimonial_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('testimonial_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('testimonial_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('testimonial_desk', 'Deskripsi', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'testimonial_judul' => $this->input->post('testimonial_judul'),
				'testimonial_subjudul' => $this->input->post('testimonial_subjudul'),
				'testimonial_desk' => $this->input->post('testimonial_desk'),
			];

			
			$save_testimonial = $this->model_testimonial->change($id, $save_data);

			if ($save_testimonial) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/testimonial', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/testimonial');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/testimonial');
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
	* delete Testimonials
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('testimonial_delete');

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
            set_message(cclang('has_been_deleted', 'testimonial'), 'success');
        } else {
            set_message(cclang('error_delete', 'testimonial'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Testimonials
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('testimonial_view');

		$this->data['testimonial'] = $this->model_testimonial->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Testimonial Detail');
		$this->render('backend/standart/administrator/testimonial/testimonial_view', $this->data);
	}
	
	/**
	* delete Testimonials
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$testimonial = $this->model_testimonial->find($id);

		
		
		return $this->model_testimonial->remove($id);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('testimonial_export');

		$this->model_testimonial->export('testimonial', 'testimonial');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('testimonial_export');

		$this->model_testimonial->pdf('testimonial', 'testimonial');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('testimonial_export');

		$table = $title = 'testimonial';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_testimonial->find($id);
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


/* End of file testimonial.php */
/* Location: ./application/controllers/administrator/Testimonial.php */