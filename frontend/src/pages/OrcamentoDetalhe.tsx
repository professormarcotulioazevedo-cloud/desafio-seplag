import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { FormEvent, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { formatCurrency, formatPercent, Orcamento, request, show } from '../lib/api';

export function OrcamentoDetalhe() {
  const { id } = useParams();
  const client = useQueryClient();
  const [observacao, setObservacao] = useState('');
  const { data, isLoading } = useQuery({ queryKey: ['orcamento', id], queryFn: () => request<Orcamento>(`/orcamentos/${id}`) });
  const revisao = useMutation({
    mutationFn: () => request<Orcamento>(`/orcamentos/${id}/revisao`, { method: 'PATCH', body: JSON.stringify({ observacao }) }),
    onSuccess: () => client.invalidateQueries({ queryKey: ['orcamento', id] }),
  });

  function submit(event: FormEvent) {
    event.preventDefault();
    revisao.mutate();
  }

  if (isLoading || !data) return <section className="content">Carregando detalhamento...</section>;

  return (
    <section className="content">
      <div className="page-title">
        <div>
          <Link to="/orcamentos" className="muted-link">Voltar</Link>
          <h1>{data.orgao?.sigla} - {data.acao_nome}</h1>
          <p>{data.programa_nome}</p>
        </div>
        <span className={`badge ${data.status}`}>{data.status}</span>
      </div>
      <div className="detail-grid">
        <article className="panel">
          <h2>Classificacao</h2>
          <Info label="Orgao" value={`${data.orgao?.sigla} - ${data.orgao?.nome}`} />
          <Info label="Unidade gestora" value={data.unidade_gestora} />
          <Info label="Funcao" value={data.funcao} />
          <Info label="Subfuncao" value={data.subfuncao} />
          <Info label="Natureza" value={data.natureza_despesa} />
          <Info label="Fonte" value={data.fonte_recurso} />
        </article>
        <article className="panel">
          <h2>Valores</h2>
          <Info label="Dotacao inicial" value={formatCurrency(data.dotacao_inicial)} />
          <Info label="Suplementacoes" value={formatCurrency(data.suplementacoes)} />
          <Info label="Anulacoes" value={formatCurrency(data.anulacoes)} />
          <Info label="Dotacao atualizada" value={formatCurrency(data.dotacao_atualizada)} />
          <Info label="Empenhado" value={formatCurrency(data.valor_empenhado)} />
          <Info label="Liquidado" value={formatCurrency(data.valor_liquidado)} />
          <Info label="Pago" value={formatCurrency(data.valor_pago)} />
          <Info label="Saldo" value={formatCurrency(data.saldo)} />
          <Info label="Percentual" value={formatPercent(data.percentual_execucao)} />
        </article>
      </div>
      <article className="panel">
        <h2>Revisao</h2>
        {data.revisado ? <div className="alert success">Revisado por {data.revisado_por} em {new Date(data.data_revisao!).toLocaleString('pt-BR')}. {show(data.observacao_revisao)}</div> : <div className="alert">Orcamento ainda nao revisado.</div>}
        <form className="review-form" onSubmit={submit}>
          <textarea placeholder="Observacao da revisao" value={observacao} onChange={(event) => setObservacao(event.target.value)} />
          <button className="primary" disabled={revisao.isPending}>{revisao.isPending ? 'Salvando...' : 'Marcar como Revisado'}</button>
        </form>
        {revisao.isSuccess && <div className="alert success">Revisao registrada com sucesso.</div>}
      </article>
      <article className="panel">
        <h2>Contratos vinculados</h2>
        <div className="table-wrap">
          <table>
            <thead><tr><th>Numero</th><th>Fornecedor</th><th>Objeto</th><th>Status</th><th>Valor</th></tr></thead>
            <tbody>
              {data.contratos?.length ? data.contratos.map((contrato) => (
                <tr key={contrato.id}><td>{contrato.numero_contrato}</td><td>{contrato.fornecedor}</td><td>{contrato.objeto}</td><td><span className={`badge ${contrato.status}`}>{contrato.status}</span></td><td>{formatCurrency(contrato.valor)}</td></tr>
              )) : <tr><td colSpan={5}>Informacao nao disponivel.</td></tr>}
            </tbody>
          </table>
        </div>
      </article>
    </section>
  );
}

function Info({ label, value }: { label: string; value: unknown }) {
  return <div className="kv"><span>{label}</span><b>{show(value)}</b></div>;
}
