<?php
defined('BASEPATH') OR exit('No direct script access allowed');


/**
*| --------------------------------------------------------------------------
*| Kantor Controller
*| --------------------------------------------------------------------------
*| Kantor site
*|
*/
class Kantor extends Admin	
{
	
	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_kantor');
		$this->lang->load('web_lang', $this->current_lang);
	}

	/**
	* show all Kantors
	*
	* @var $offset String
	*/
	public function index($offset = 0)
	{
		$this->is_allowed('kantor_list');

		$filter = $this->input->get('q');
		$field 	= $this->input->get('f');

		$this->data['kantors'] = $this->model_kantor->get($filter, $field, $this->limit_page, $offset);
		$this->data['kantor_counts'] = $this->model_kantor->count_all($filter, $field);

		$config = [
			'base_url'     => 'administrator/kantor/index/',
			'total_rows'   => $this->model_kantor->count_all($filter, $field),
			'per_page'     => $this->limit_page,
			'uri_segment'  => 4,
		];

		$this->data['pagination'] = $this->pagination($config);

		$this->template->title('Alamat Kantor List');
		$this->render('backend/standart/administrator/kantor/kantor_list', $this->data);
	}
	
	/**
	* Add new kantors
	*
	*/
	public function add()
	{
		$this->is_allowed('kantor_add');

		$this->template->title('Alamat Kantor New');
		$this->render('backend/standart/administrator/kantor/kantor_add', $this->data);
	}

	/**
	* Add New Kantors
	*
	* @return JSON
	*/
	public function add_save()
	{
		if (!$this->is_allowed('kantor_add', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}

		$this->form_validation->set_rules('kantor_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('kantor_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('kantor_notelp', 'Nomor Telepon', 'trim|required');
		$this->form_validation->set_rules('kantor_email', 'Email ', 'trim|required');
		$this->form_validation->set_rules('kantor_alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('kantor_linkmaps', 'Maps', 'trim|required');
		

		if ($this->form_validation->run()) {
		
			$save_data = [
				'kantor_judul' => $this->input->post('kantor_judul'),
				'kantor_subjudul' => $this->input->post('kantor_subjudul'),
				'kantor_notelp' => $this->input->post('kantor_notelp'),
				'kantor_email' => $this->input->post('kantor_email'),
				'kantor_alamat' => $this->input->post('kantor_alamat'),
				'kantor_linkmaps' => $this->input->post('kantor_linkmaps'),
			];

			
			$save_kantor = $this->model_kantor->store($save_data);
            

			if ($save_kantor) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $save_kantor;
					$this->data['message'] = cclang('success_save_data_stay', [
						anchor('administrator/kantor/edit/' . $save_kantor, 'Edit Kantor'),
						anchor('administrator/kantor', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_save_data_redirect', [
						anchor('administrator/kantor/edit/' . $save_kantor, 'Edit Kantor')
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/kantor');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/kantor');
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
	* Update view Kantors
	*
	* @var $id String
	*/
	public function edit($id)
	{
		$this->is_allowed('kantor_update');

		$this->data['kantor'] = $this->model_kantor->find($id);

		$this->template->title('Alamat Kantor Update');
		$this->render('backend/standart/administrator/kantor/kantor_update', $this->data);
	}

	/**
	* Update Kantors
	*
	* @var $id String
	*/
	public function edit_save($id)
	{
		if (!$this->is_allowed('kantor_update', false)) {
			echo json_encode([
				'success' => false,
				'message' => cclang('sorry_you_do_not_have_permission_to_access')
				]);
			exit;
		}
		
		$this->form_validation->set_rules('kantor_judul', 'Judul', 'trim|required');
		$this->form_validation->set_rules('kantor_subjudul', 'Sub Judul', 'trim|required');
		$this->form_validation->set_rules('kantor_notelp', 'Nomor Telepon', 'trim|required');
		$this->form_validation->set_rules('kantor_email', 'Email ', 'trim|required');
		$this->form_validation->set_rules('kantor_alamat', 'Alamat', 'trim|required');
		$this->form_validation->set_rules('kantor_linkmaps', 'Maps', 'trim|required');
		
		if ($this->form_validation->run()) {
		
			$save_data = [
				'kantor_judul' => $this->input->post('kantor_judul'),
				'kantor_subjudul' => $this->input->post('kantor_subjudul'),
				'kantor_notelp' => $this->input->post('kantor_notelp'),
				'kantor_email' => $this->input->post('kantor_email'),
				'kantor_alamat' => $this->input->post('kantor_alamat'),
				'kantor_linkmaps' => $this->input->post('kantor_linkmaps'),
			];

			
			$save_kantor = $this->model_kantor->change($id, $save_data);

			if ($save_kantor) {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = true;
					$this->data['id'] 	   = $id;
					$this->data['message'] = cclang('success_update_data_stay', [
						anchor('administrator/kantor', ' Go back to list')
					]);
				} else {
					set_message(
						cclang('success_update_data_redirect', [
					]), 'success');

            		$this->data['success'] = true;
					$this->data['redirect'] = base_url('administrator/kantor');
				}
			} else {
				if ($this->input->post('save_type') == 'stay') {
					$this->data['success'] = false;
					$this->data['message'] = cclang('data_not_change');
				} else {
            		$this->data['success'] = false;
            		$this->data['message'] = cclang('data_not_change');
					$this->data['redirect'] = base_url('administrator/kantor');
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
	* delete Kantors
	*
	* @var $id String
	*/
	public function delete($id = null)
	{
		$this->is_allowed('kantor_delete');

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
            set_message(cclang('has_been_deleted', 'kantor'), 'success');
        } else {
            set_message(cclang('error_delete', 'kantor'), 'error');
        }

		redirect_back();
	}

		/**
	* View view Kantors
	*
	* @var $id String
	*/
	public function view($id)
	{
		$this->is_allowed('kantor_view');

		$this->data['kantor'] = $this->model_kantor->join_avaiable()->filter_avaiable()->find($id);

		$this->template->title('Alamat Kantor Detail');
		$this->render('backend/standart/administrator/kantor/kantor_view', $this->data);
	}
	
	/**
	* delete Kantors
	*
	* @var $id String
	*/
	private function _remove($id)
	{
		$kantor = $this->model_kantor->find($id);

		
		
		return $this->model_kantor->remove($id);
	}
	
	
	/**
	* Export to excel
	*
	* @return Files Excel .xls
	*/
	public function export()
	{
		$this->is_allowed('kantor_export');

		$this->model_kantor->export('kantor', 'kantor');
	}

	/**
	* Export to PDF
	*
	* @return Files PDF .pdf
	*/
	public function export_pdf()
	{
		$this->is_allowed('kantor_export');

		$this->model_kantor->pdf('kantor', 'kantor');
	}


	public function single_pdf($id = null)
	{
		$this->is_allowed('kantor_export');

		$table = $title = 'kantor';
		$this->load->library('HtmlPdf');
      
        $config = array(
            'orientation' => 'p',
            'format' => 'a4',
            'marges' => array(5, 5, 5, 5)
        );

        $this->pdf = new HtmlPdf($config);
        $this->pdf->setDefaultFont('stsongstdlight'); 

        $result = $this->db->get($table);
       
        $data = $this->model_kantor->find($id);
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


/* End of file kantor.php */
/* Location: ./application/controllers/administrator/Kantor.php */