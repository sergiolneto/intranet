package com.intranet.application.service;

import com.intranet.domain.model.Venda;
import com.intranet.infrastructure.repository.VendaRepository;
import org.springframework.stereotype.Service;

import java.util.List;
import java.util.UUID;

@Service
public class VendaService {

    private final VendaRepository repository;

    public VendaService(VendaRepository repository) {
        this.repository = repository;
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
