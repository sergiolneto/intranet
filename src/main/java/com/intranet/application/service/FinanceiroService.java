package com.intranet.application.service;

import com.intranet.domain.model.PedidoFinanceiro;
import com.intranet.infrastructure.repository.PedidoFinanceiroRepository;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.UUID;

@Service
public class FinanceiroService {

    private final PedidoFinanceiroRepository repository;

    public FinanceiroService(PedidoFinanceiroRepository repository) {
        this.repository = repository;
    }

    public void criarPedido(String unidadeId, String item, Integer quantidade, String tipo) {
        PedidoFinanceiro pedido = new PedidoFinanceiro();
        pedido.setId(UUID.randomUUID().toString());
        pedido.setUnidadeId(unidadeId);
        pedido.setItem(item);
        pedido.setQuantidade(quantidade);
        pedido.setDataSolicitacao(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm")));
        pedido.setStatus("Pendente");
        // We'll add a 'tipo' field to the model if possible or use a convention in 'item'
        // For now, let's just use the existing fields and assume 'item' can contain details.
        repository.save(pedido);
    }

    public java.util.List<PedidoFinanceiro> listarTodos() {
        return repository.findAll();
    }
}
