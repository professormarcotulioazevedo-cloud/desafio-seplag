import { useQuery } from '@tanstack/react-query';
import { Link } from 'react-router-dom';
import { formatCurrency, formatPercent, Orcamento, Paginated, request } from '../lib/api';
import { useState } from 'react';

export function Orcamentos() {
  const [params, setParams] = useState({ orgao: '', programa: '', status: '', page: 1, sort: 'id', direction: 'desc' });
  const query = new URLSearchParams({ ...params, page: String(params.page), per_page: '15' }).toString();
  const { data, isLoading } = useQuery({ queryKey: ['orcamentos', params], queryFn: () => request<Paginated<Orcamento>>(`/orcamentos?${query}`) });

  const set = (key: string, value: string | number) => setParams((old) => ({ ...old, [key]: value, page: key === 'page' ? Number(value) : 1 }));

  return (
    <section className="content">
      <div className="page-title"><h1>Orcamentos</h1></div>
      <div className="filters">
        <input placeholder="Orgao" value={params.orgao} onChange={(e) => set('orgao', e.target.value)} />
        <input placeholder="Programa" value={params.programa} onChange={(e) => set('programa', e.target.value)} />
        <select value={params.status} onChange={(e) => set('status', e.target.value)}>
          <option value="">Todos os status</option>
          <option value="sem_execucao">Sem execucao</option>
          <option value="em_execucao">Em execucao</option>
          <option value="executado">Executado</option>
          <option value="saldo_negativo">Saldo negativo</option>
          <option value="inconsistente">Inconsistente</option>
        </select>
        <select value={params.sort} onChange={(e) => set('sort', e.target.value)}>
          <option value="id">Mais recentes</option>
          <option value="dotacao_atualizada">Dotacao</option>
          <option value="percentual_execucao">Percentual</option>
          <option value="valor_empenhado">Empenhado</option>
        </select>
      </div>
      <div className="table-wrap">
        <table>
          <thead><tr><th>Orgao</th><th>Programa / Acao</th><th>Status</th><th>Dotacao</th><th>Empenhado</th><th>%</th><th></th></tr></thead>
          <tbody>
            {isLoading && <tr><td colSpan={7}>Carregando...</td></tr>}
            {data?.data.map((orcamento) => (
              <tr key={orcamento.id}>
                <td><strong>{orcamento.orgao?.sigla}</strong><span>{orcamento.ano}</span></td>
                <td><strong>{orcamento.programa_nome}</strong><span>{orcamento.acao_nome}</span></td>
                <td><span className={`badge ${orcamento.status}`}>{orcamento.status}</span></td>
                <td>{formatCurrency(orcamento.dotacao_atualizada)}</td>
                <td>{formatCurrency(orcamento.valor_empenhado)}</td>
                <td>{formatPercent(orcamento.percentual_execucao)}</td>
                <td><Link className="link-button" to={`/orcamentos/${orcamento.id}`}>Detalhar</Link></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      {data && <Pagination page={data.current_page} last={data.last_page} onPage={(page) => set('page', page)} />}
    </section>
  );
}

function Pagination({ page, last, onPage }: { page: number; last: number; onPage: (page: number) => void }) {
  return <div className="pagination"><button disabled={page <= 1} onClick={() => onPage(page - 1)}>Anterior</button><span>{page} de {last}</span><button disabled={page >= last} onClick={() => onPage(page + 1)}>Proxima</button></div>;
}
