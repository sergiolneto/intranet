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

    public void criarPedido(String unidadeId, String item, Integer quantidade) {
        PedidoFinanceiro pedido = new PedidoFinanceiro();
        pedido.setId(UUID.randomUUID().toString());
        pedido.setUnidadeId(unidadeId);
        pedido.setItem(item);
        pedido.setQuantidade(quantidade);
        pedido.setDataSolicitacao(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm")));
        pedido.setStatus("Pendente");
        
        repository.save(pedido);
    }
}
