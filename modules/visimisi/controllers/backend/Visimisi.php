<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Visimisi Controller
*| --------------------------------------------------------------------------
*| Visimisi site
*|
*/
class Visimisi extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_visimisi');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Visimisis
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('visimisi_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['visimisis'] = $this->model_visimisi->get($filter, $field, $this->limit_page, $offset);
		$this->data['visimisi_counts'] = $this->model_visimisi->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/visimisi/index/',
			'total_rows'   => $this->model_visimisi->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Visi-Misi List');
		$this->render('backend/standart/administrator/visimisi/visimisi_list', $this->data);
	}
	
	/**
	* Add new visimisis
	*
	*/
	public function add()
	{
		$this->is_allowed('visimisi_add');

		$this->template->title('Visi-Misi New');
		$this->render('backend/standart/administrator/visimisi/visimisi_add', $this->data);
	}

	/**
	* Add New Visimisis
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('visimisi_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('visimisi_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('visimisi_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('visimisi_desk', 'Deskripsi', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'visimisi_judul' => $this->input->post('visimisi_judul'),
				'visimisi_subjudul' => $this->input->post('visimisi_subjudul'),
				'visimisi_desk' => $this->input->post('visimisi_desk'),
			];

			
			$save_visimisi = $this->model_visimisi->store($save_data);
            

			if ($save_visimisi) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_visimisi;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/visimisi/edit/' . $save_visimisi, 'Edit Visimisi'),
						anchor('administrator/visimisi', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/visimisi/edit/' . $save_visimisi, 'Edit Visimisi')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/visimisi');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/visimisi');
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
	* Update view Visimisis
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('visimisi_update');

		$this->data['visimisi'] = $this->model_visimisi->find($id);

		$this->template->title('Visi-Misi Update');
		$this->render('backend/standart/administrator/visimisi/visimisi_update', $this->data);
	}

	/**
	* Update Visimisis
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('visimisi_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('visimisi_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('visimisi_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('visimisi_desk', 'Deskripsi', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'visimisi_judul' => $this->input->post('visimisi_judul'),
				'visimisi_subjudul' => $this->input->post('visimisi_subjudul'),
				'visimisi_desk' => $this->input->post('visimisi_desk'),
			];

			
			$save_visimisi = $this->model_visimisi->change($id, $save_data);

			if ($save_visimisi) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/visimisi', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/visimisi');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/visimisi');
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
	* delete Visimisis
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('visimisi_delete');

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
            set_message(cclang('has_been_deleted', 'visimisi'), 'success');
        } else {
            set_message(cclang('error_delete', 'visimisi'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Visimisis
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('visimisi_view');

		$this->data['visimisi'] = $this->model_visimisi->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Visi-Misi Detail');
		$this->render('backend/standart/administrator/visimisi/visimisi_view', $this->data);
	}
	
	/**
	* delete Visimisis
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$visimisi = $this->model_visimisi->find($id);

		
		
		return $this->model_visimisi->remove($id);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('visimisi_export');

		$this->model_visimisi->export('visimisi', 'visimisi');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('visimisi_export');

		$this->model_visimisi->pdf('visimisi', 'visimisi');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('visimisi_export');

		$table = $title = 'visimisi';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_visimisi->find($id);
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


/* End of file visimisi.php */
/* Location: ./application/controllers/administrator/Visimisi.php */