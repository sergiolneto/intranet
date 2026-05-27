package com.intranet.application.service;

import com.intranet.domain.model.Venda;
import com.intranet.infrastructure.repository.VendaRepository;
import org.springframework.stereotype.Service;

import java.util.List;
import java.util.UUID;

@Service
public class VendaService {

    private final VendaRepository repository;
    private final PontoService pontoService;

    public VendaService(VendaRepository repository, PontoService pontoService) {
        this.repository = repository;
        this.pontoService = pontoService;
    }

    public Venda criarVenda(String vendedor, String cliente, String produto,
                            Double valor, Integer quantidade, String dataVenda) {
        Venda venda = new Venda();
        venda.setId(UUID.randomUUID().toString());
        venda.setVendedor(vendedor);
        venda.setCliente(cliente);
        venda.setProduto(produto);
        venda.setValor(valor);
        venda.setQuantidade(quantidade);
        venda.setDataVenda(dataVenda);
        venda.setStatus("Realizada");

        repository.save(venda);

        // Award points: 1 point for every 10 currency units
        int totalValor = (int) (valor * quantidade);
        int pontos = totalValor / 10;
        if (pontos > 0) {
            pontoService.adicionarPontos(vendedor, pontos);
        }

        return venda;
    }

    public List<Venda> listarTodas() {
        return repository.findAll();
    }

    public List<Venda> listarPorVendedor(String vendedor) {
        return repository.findAll().stream()
                .filter(v -> vendedor.equals(v.getVendedor()))
                .toList();
    }
}
