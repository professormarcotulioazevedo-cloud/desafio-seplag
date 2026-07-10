import { useQuery } from '@tanstack/react-query';
import { Bar, BarChart, CartesianGrid, Legend, Line, LineChart, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import { request } from '../lib/api';

type GraficosData = {
  execucao_por_orgao: { sigla: string; dotacao: number; empenhado: number; percentual: number }[];
  execucao_por_programa: { programa_nome: string; dotacao: number; empenhado: number }[];
  evolucao_mensal: { mes: string; empenhado: number; pago: number }[];
};

const formatCompact = (value: number) =>
  new Intl.NumberFormat('pt-BR', { notation: 'compact', compactDisplay: 'short' }).format(value);

export function Graficos() {
  const { data, isLoading } = useQuery({ queryKey: ['graficos'], queryFn: () => request<GraficosData>('/graficos') });
  if (isLoading || !data) return <section className="content">Carregando graficos...</section>;

  return (
    <section className="content">
      <div className="page-title"><h1>Dashboard Analitico</h1></div>
      <div className="chart-grid">
        <article className="panel chart">
          <h2>Execucao por orgao</h2>
          <ResponsiveContainer width="100%" height={320}>
            <BarChart data={data.execucao_por_orgao}>
              <CartesianGrid strokeDasharray="3 3" /><XAxis dataKey="sigla" /><YAxis width={90} tickFormatter={formatCompact} /><Tooltip /><Legend />
              <Bar dataKey="dotacao" fill="#1f6f78" name="Dotacao" />
              <Bar dataKey="empenhado" fill="#e6a23c" name="Empenhado" />
            </BarChart>
          </ResponsiveContainer>
        </article>
        <article className="panel chart">
          <h2>Evolucao mensal</h2>
          <ResponsiveContainer width="100%" height={320}>
            <LineChart data={data.evolucao_mensal}>
              <CartesianGrid strokeDasharray="3 3" /><XAxis dataKey="mes" /><YAxis width={90} tickFormatter={formatCompact} /><Tooltip /><Legend />
              <Line type="monotone" dataKey="empenhado" stroke="#1f6f78" strokeWidth={3} />
              <Line type="monotone" dataKey="pago" stroke="#b85042" strokeWidth={3} />
            </LineChart>
          </ResponsiveContainer>
        </article>
        <article className="panel chart wide">
          <h2>Execucao por programa</h2>
          <ResponsiveContainer width="100%" height={360}>
            <BarChart data={data.execucao_por_programa} layout="vertical" margin={{ left: 160 }}>
              <CartesianGrid strokeDasharray="3 3" /><XAxis type="number" tickFormatter={formatCompact} /><YAxis dataKey="programa_nome" type="category" width={160} /><Tooltip /><Legend />
              <Bar dataKey="dotacao" fill="#1f6f78" name="Dotacao" />
              <Bar dataKey="empenhado" fill="#e6a23c" name="Empenhado" />
            </BarChart>
          </ResponsiveContainer>
        </article>
      </div>
    </section>
  );
}