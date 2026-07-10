import { useQuery } from '@tanstack/react-query';
import { AlertTriangle, CheckCircle2, ClipboardList, Landmark } from 'lucide-react';
import { formatCurrency, formatPercent, request } from '../lib/api';

type DashboardData = {
  total_orgaos: number;
  total_contratos: number;
  total_orcamentos: number;
  orcamento_total: number;
  empenhado: number;
  liquidado: number;
  pago: number;
  saldo: number;
  percentual_execucao: number;
  inconsistencias: number;
  revisados: number;
  ultima_atualizacao: string;
};

export function Dashboard() {
  const { data, isLoading } = useQuery({ queryKey: ['dashboard'], queryFn: () => request<DashboardData>('/dashboard') });

  if (isLoading || !data) return <section className="content">Carregando indicadores...</section>;

  return (
    <section className="content">
      <div className="page-title">
        <div>
          <h1>Dashboard</h1>
          <p>Ultima atualizacao: {new Date(data.ultima_atualizacao).toLocaleString('pt-BR')}</p>
        </div>
      </div>
      <div className="metric-grid">
        <article className="metric"><Landmark /><span>Orcamento total</span><strong>{formatCurrency(data.orcamento_total)}</strong></article>
        <article className="metric"><ClipboardList /><span>Empenhado</span><strong>{formatCurrency(data.empenhado)}</strong></article>
        <article className="metric"><CheckCircle2 /><span>Pago</span><strong>{formatCurrency(data.pago)}</strong></article>
        <article className="metric warning"><AlertTriangle /><span>Inconsistencias</span><strong>{data.inconsistencias}</strong></article>
      </div>
      <div className="panel-grid">
        <article className="panel">
          <h2>Execucao geral</h2>
          <div className="progress"><span style={{ width: `${Math.min(data.percentual_execucao, 100)}%` }} /></div>
          <strong>{formatPercent(data.percentual_execucao)}</strong>
          <div className="kv"><span>Liquidado</span><b>{formatCurrency(data.liquidado)}</b></div>
          <div className="kv"><span>Saldo</span><b>{formatCurrency(data.saldo)}</b></div>
        </article>
        <article className="panel">
          <h2>Base monitorada</h2>
          <div className="stat-row"><span>Orgaos</span><strong>{data.total_orgaos}</strong></div>
          <div className="stat-row"><span>Orcamentos</span><strong>{data.total_orcamentos}</strong></div>
          <div className="stat-row"><span>Contratos</span><strong>{data.total_contratos}</strong></div>
          <div className="stat-row"><span>Revisados</span><strong>{data.revisados}</strong></div>
        </article>
      </div>
    </section>
  );
}
