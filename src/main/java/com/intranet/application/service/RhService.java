package com.intranet.application.service;

import com.intranet.domain.model.SolicitacaoRh;
import com.intranet.infrastructure.repository.SolicitacaoRhRepository;
import org.springframework.stereotype.Service;

import java.util.UUID;

@Service
public class RhService {

    private final SolicitacaoRhRepository repository;

    public RhService(SolicitacaoRhRepository repository) {
        this.repository = repository;
    }

    public void criarSolicitacao(String idColaborador, String tipo, String dataInicio, String dataFim) {
        SolicitacaoRh solicitacao = new SolicitacaoRh();
        solicitacao.setId(UUID.randomUUID().toString());
        solicitacao.setIdColaborador(idColaborador);
        solicitacao.setTipo(tipo);
        solicitacao.setDataInicio(dataInicio);
        solicitacao.setDataFim(dataFim);
        solicitacao.setStatus("Pendente");
        
        repository.save(solicitacao);
    }

    public java.util.List<SolicitacaoRh> listarTodas() {
        return repository.findAll();
    }
}
