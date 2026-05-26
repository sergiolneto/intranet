package com.intranet.web;

import com.intranet.application.service.RhService;
import com.intranet.infrastructure.web.RhController;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.WebMvcTest;
import org.springframework.boot.test.mock.mockito.MockBean;
import org.springframework.test.web.servlet.MockMvc;

import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;

@WebMvcTest(controllers = RhController.class)
public class RhControllerTest {

    @Autowired
    private MockMvc mockMvc;

    @MockBean
    private RhService rhService;

    @Test
    public void deveCriarSolicitacaoComSucesso() throws Exception {
        mockMvc.perform(post("/api/rh/solicitacoes")
                .contentType(org.springframework.http.MediaType.APPLICATION_JSON)
                .content("{\"idColaborador\":\"123\",\"tipo\":\"Férias\",\"dataInicio\":\"01/06/2026\",\"dataFim\":\"30/06/2026\"}"))
                .andExpect(status().isOk());
    }
}
