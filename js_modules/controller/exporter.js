// Credito controller
const exporter_routes = {
  getAll: 'api/v2/creditos/search_all',
  getByCliente: `api/v2/creditos/search_all/cliente`,
  getByPrenda: `api/v2/creditos/search_all/prenda`,
  get: (id) => `api/v2/credito/${id}`,
  create: 'api/v2/credito/create',
  update: 'api/v2/credito/update',
  get_data: 'Exporter/data_exportacion'
}

class Exporter extends Corex {
    async get_data(data) {
        return this.request(exporter_routes.get_data, { method: 'POST', body: data });
    }
    async update(data) {
        return this.request(exporter_routes.update, { method: 'POST', body: data });
    }
  async delete(id) {
    const formData = new FormData();
    formData.append('id', id);
    return this.request(exporter_routes.delete, { method: 'POST', body: formData });
  }
  async getById(id) {
    return this.request(exporter_routes.get(id));
  }
  async getAll(filters) {
    return this.request(exporter_routes.getAll, { method: 'POST', body: filters });
  }
}

const exporter_api = new Exporter();
window.exporter_api = exporter_api;