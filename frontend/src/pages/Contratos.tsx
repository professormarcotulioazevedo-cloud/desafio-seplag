import { useQuery } from '@tanstack/react-query';
import { useState } from 'react';
import { Contrato, formatCurrency, Paginated, request } from '../lib/api';

export function Contratos() {
  const [params, setParams] = useState({ orgao: '', fornecedor: '', status: '', page: 1 });
  const query = new URLSearchParams({ ...params, page: String(params.page), per_page: '15' }).toString();
  const { data, isLoading } = useQuery({ queryKey: ['contratos', params], queryFn: () => request<Paginated<Contrato>>(`/contratos?${query}`) });
  const set = (key: string, value: string | number) => setParams((old) => ({ ...old, [key]: value, page: key === 'page' ? Number(value) : 1 }));

  return (
    <section className="content">
      <div className="page-title"><h1>Contratos</h1></div>
      <div className="filters">
        <input placeholder="Orgao" value={params.orgao} onChange={(e) => set('orgao', e.target.value)} />
        <input placeholder="Fornecedor" value={params.fornecedor} onChange={(e) => set('fornecedor', e.target.value)} />
        <select value={params.status} onChange={(e) => set('status', e.target.value)}>
          <option value="">Todos os status</option>
          <option value="vigente">Vigente</option>
          <option value="vencido">Vencido</option>
          <option value="encerrado">Encerrado</option>
          <option value="suspenso">Suspenso</option>
        </select>
      </div>
      <div className="table-wrap">
        <table>
          <thead><tr><th>Numero</th><th>Orgao</th><th>Fornecedor</th><th>Status</th><th>Vigencia</th><th>Valor</th></tr></thead>
          <tbody>
            {isLoading && <tr><td colSpan={6}>Carregando...</td></tr>}
            {data?.data.map((contrato) => (
              <tr key={contrato.id}>
                <td>{contrato.numero_contrato}</td>
                <td>{contrato.orcamento?.orgao?.sigla}</td>
                <td>{contrato.fornecedor}</td>
                <td><span className={`badge ${contrato.status}`}>{contrato.status}</span></td>
                <td>{new Date(contrato.inicio_vigencia).toLocaleDateString('pt-BR')} a {new Date(contrato.fim_vigencia).toLocaleDateString('pt-BR')}</td>
                <td>{formatCurrency(contrato.valor)}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {data && <div className="pagination"><button disabled={data.current_page <= 1} onClick={() => set('page', data.current_page - 1)}>Anterior</button><span>{data.current_page} de {data.last_page}</span><button disabled={data.current_page >= data.last_page} onClick={() => set('page', data.current_page + 1)}>Proxima</button></div>}
    </section>
  );
}
