<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace TencentCloud\Adp\V20260520;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Adp\V20260520\Models as Models;

/**
 * @method Models\CallMCPToolResponse CallMCPTool(Models\CallMCPToolRequest $req) 用户在 MCP App iframe 内触发的工具调用
 * @method Models\CheckLabelResponse CheckLabel(Models\CheckLabelRequest $req) 校验标签
 * @method Models\CopyAgentFromAppResponse CopyAgentFromApp(Models\CopyAgentFromAppRequest $req) 复制 Agent（目前仅支持claw模式））
 * @method Models\CopyAppResponse CopyApp(Models\CopyAppRequest $req) 复制应用
 * @method Models\CreateAgentResponse CreateAgent(Models\CreateAgentRequest $req) 创建Agent（目前仅支持claw模式）
 * @method Models\CreateAppResponse CreateApp(Models\CreateAppRequest $req) 创建应用
 * @method Models\CreateAppTriggerResponse CreateAppTrigger(Models\CreateAppTriggerRequest $req) CreateAppTrigger
 * @method Models\CreateCategoryResponse CreateCategory(Models\CreateCategoryRequest $req) 创建分类
 * @method Models\CreateChannelResponse CreateChannel(Models\CreateChannelRequest $req) 创建渠道（通过scene区分B端应用发布渠道与C端IM渠道）
 * @method Models\CreateConversationResponse CreateConversation(Models\CreateConversationRequest $req) 新建会话
 * @method Models\CreateKBResponse CreateKB(Models\CreateKBRequest $req) 创建知识库
 * @method Models\CreateLabelResponse CreateLabel(Models\CreateLabelRequest $req) 创建标签
 * @method Models\CreateMsgRecordCategoryResponse CreateMsgRecordCategory(Models\CreateMsgRecordCategoryRequest $req) 创建一条消息记录分类，支持指定分类名称与父分类（ParentId 为 0 时表示一级分类）
 * @method Models\CreatePluginResponse CreatePlugin(Models\CreatePluginRequest $req) 获取插件详情
 * @method Models\CreatePromptTemplateResponse CreatePromptTemplate(Models\CreatePromptTemplateRequest $req) 创建提示词模板
 * @method Models\CreatePromptTemplateLabelResponse CreatePromptTemplateLabel(Models\CreatePromptTemplateLabelRequest $req) 创建提示词模板标签
 * @method Models\CreateQAGenerationTaskResponse CreateQAGenerationTask(Models\CreateQAGenerationTaskRequest $req) 创建 QA 生成任务
 * @method Models\CreateQAListResponse CreateQAList(Models\CreateQAListRequest $req) 批量创建 QA
 * @method Models\CreateReleaseResponse CreateRelease(Models\CreateReleaseRequest $req) 新增发布任务
 * @method Models\CreateSSETokenResponse CreateSSEToken(Models\CreateSSETokenRequest $req) 创建 SSE Token
 * @method Models\CreateSimilarQuestionResponse CreateSimilarQuestion(Models\CreateSimilarQuestionRequest $req) 创建相似问生成任务
 * @method Models\CreateSkillResponse CreateSkill(Models\CreateSkillRequest $req) 创建skill
 * @method Models\CreateSkillShareResponse CreateSkillShare(Models\CreateSkillShareRequest $req) 提交自定义Skill至企业级共享审批（两段式：提交→审批→回调创建共享任务）
 * @method Models\CreateSpaceResponse CreateSpace(Models\CreateSpaceRequest $req) 创建空间
 * @method Models\CreateVariableResponse CreateVariable(Models\CreateVariableRequest $req) 创建参数变量
 * @method Models\CreateWebSocketTokenResponse CreateWebSocketToken(Models\CreateWebSocketTokenRequest $req) 创建 WebSocket Token
 * @method Models\CreateWorkflowRunResponse CreateWorkflowRun(Models\CreateWorkflowRunRequest $req) 本接口用来创建工作流的异步运行实例，创建成功后工作流会在后台异步运行，接口返回工作流运行实例ID（WorkflowRunId）等信息。后面可通过调用DescribeWorkflowRun接口查工作流运行的详情。
注意：工作流的异步运行是基于应用的，需要先把对应的应用配置成“单工作流模式”，才能创建成功。
 * @method Models\CreateWorkspaceCredentialResponse CreateWorkspaceCredential(Models\CreateWorkspaceCredentialRequest $req) 创建工作空间凭证
 * @method Models\DeleteAgentResponse DeleteAgent(Models\DeleteAgentRequest $req) 删除Agent
 * @method Models\DeleteAppResponse DeleteApp(Models\DeleteAppRequest $req) 删除应用
 * @method Models\DeleteAppTriggerResponse DeleteAppTrigger(Models\DeleteAppTriggerRequest $req) DeleteAppTrigger
 * @method Models\DeleteCategoryResponse DeleteCategory(Models\DeleteCategoryRequest $req) 删除分类
 * @method Models\DeleteChannelResponse DeleteChannel(Models\DeleteChannelRequest $req) 删除渠道（通过scene区分场景）
 * @method Models\DeleteConversationResponse DeleteConversation(Models\DeleteConversationRequest $req) 删除会话
 * @method Models\DeleteDocListResponse DeleteDocList(Models\DeleteDocListRequest $req) 批量删除文档
 * @method Models\DeleteKBResponse DeleteKB(Models\DeleteKBRequest $req) 删除知识库
 * @method Models\DeleteLabelListResponse DeleteLabelList(Models\DeleteLabelListRequest $req) 批量删除标签
 * @method Models\DeleteMsgRecordCategoryResponse DeleteMsgRecordCategory(Models\DeleteMsgRecordCategoryRequest $req) 删除指定的消息记录分类
 * @method Models\DeletePluginResponse DeletePlugin(Models\DeletePluginRequest $req) 修改插件
 * @method Models\DeletePromptTemplateResponse DeletePromptTemplate(Models\DeletePromptTemplateRequest $req) 删除提示词模板
 * @method Models\DeletePromptTemplateLabelResponse DeletePromptTemplateLabel(Models\DeletePromptTemplateLabelRequest $req) 删除提示词模板标签
 * @method Models\DeleteQAListResponse DeleteQAList(Models\DeleteQAListRequest $req) 批量删除 QA
 * @method Models\DeleteSkillResponse DeleteSkill(Models\DeleteSkillRequest $req) 删除自定义 Skill  鉴权：创建者 ∨ (编辑权限 ∧ 删除权限） 拒绝场景：非 Custom 类型 / 已共享 / 安全检测中 / 上架审批中 / 下架审批中
 * @method Models\DeleteSkillShareResponse DeleteSkillShare(Models\DeleteSkillShareRequest $req) 提交共享 Skill 下架审批（v2，两段式：提交→审批→回调下架共享 Skill） 鉴权：删除权 拒绝场景：未共享 / 上架审批中 / 下架审批中
 * @method Models\DeleteSpaceResponse DeleteSpace(Models\DeleteSpaceRequest $req) 删除空间
 * @method Models\DeleteVariableResponse DeleteVariable(Models\DeleteVariableRequest $req) 删除参数变量
 * @method Models\DescribeAccountListResponse DescribeAccountList(Models\DescribeAccountListRequest $req) 查看企业下的员工列表
 * @method Models\DescribeAgentDetailResponse DescribeAgentDetail(Models\DescribeAgentDetailRequest $req) 查询 Agent 详情
 * @method Models\DescribeAgentReleasePreviewListResponse DescribeAgentReleasePreviewList(Models\DescribeAgentReleasePreviewListRequest $req) 获取应用下 Agent 的发布预览列表
 * @method Models\DescribeAgentSummaryListResponse DescribeAgentSummaryList(Models\DescribeAgentSummaryListRequest $req) 查询 Agent 摘要信息列表
 * @method Models\DescribeAppResponse DescribeApp(Models\DescribeAppRequest $req) 获取应用信息
 * @method Models\DescribeAppStatisticsOverviewResponse DescribeAppStatisticsOverview(Models\DescribeAppStatisticsOverviewRequest $req) 查询应用视图下的调用统计总览，包含总调用次数、调用成功率、总tokens平均耗时及首tokens平均耗时；RAG 应用额外返回各回复方式的调用次数及占比，用于绘制饼图
 * @method Models\DescribeAppSummaryListResponse DescribeAppSummaryList(Models\DescribeAppSummaryListRequest $req) 获取应用摘要列表
 * @method Models\DescribeAppTriggerResponse DescribeAppTrigger(Models\DescribeAppTriggerRequest $req) DescribeAppTrigger
 * @method Models\DescribeAppTriggerInstanceResponse DescribeAppTriggerInstance(Models\DescribeAppTriggerInstanceRequest $req) DescribeAppTriggerInstance
 * @method Models\DescribeAppTriggerRunLogListResponse DescribeAppTriggerRunLogList(Models\DescribeAppTriggerRunLogListRequest $req) DescribeAppTriggerRunLogList
 * @method Models\DescribeAppTriggerSummaryListResponse DescribeAppTriggerSummaryList(Models\DescribeAppTriggerSummaryListRequest $req) DescribeAppTriggerSummaryList
 * @method Models\DescribeAuditLogListResponse DescribeAuditLogList(Models\DescribeAuditLogListRequest $req) 查看操作日志列表
 * @method Models\DescribeAuditLogMetaResponse DescribeAuditLogMeta(Models\DescribeAuditLogMetaRequest $req) 获取审计日志元信息
 * @method Models\DescribeCategoryListResponse DescribeCategoryList(Models\DescribeCategoryListRequest $req) 查询分类列表
 * @method Models\DescribeChannelResponse DescribeChannel(Models\DescribeChannelRequest $req) 获取渠道详情（scene区分场景）
 * @method Models\DescribeChannelListResponse DescribeChannelList(Models\DescribeChannelListRequest $req) 获取渠道列表（scene区分场景）
 * @method Models\DescribeConcurrencyLimitDetailListResponse DescribeConcurrencyLimitDetailList(Models\DescribeConcurrencyLimitDetailListRequest $req) 查询并发超限明细，包含QPM/TPM超限与专属并发超限记录，返回超限发生时间、空间、应用、模型及请求内容
 * @method Models\DescribeConflictQAResponse DescribeConflictQA(Models\DescribeConflictQARequest $req) 查询冲突问详情
 * @method Models\DescribeConflictQASummaryListResponse DescribeConflictQASummaryList(Models\DescribeConflictQASummaryListRequest $req) 查询冲突问列表
 * @method Models\DescribeConsumptionDetailListResponse DescribeConsumptionDetailList(Models\DescribeConsumptionDetailListRequest $req) 查询资源消耗明细，包含计费相关字段（消耗类型、消耗目标、消耗场景、套餐包及PU消耗等）
 * @method Models\DescribeConversationResponse DescribeConversation(Models\DescribeConversationRequest $req) 查看会话信息
 * @method Models\DescribeConversationListResponse DescribeConversationList(Models\DescribeConversationListRequest $req) 获取会话列表
 * @method Models\DescribeConversationMessageListResponse DescribeConversationMessageList(Models\DescribeConversationMessageListRequest $req) 获取会话历史消息
 * @method Models\DescribeDocResponse DescribeDoc(Models\DescribeDocRequest $req) 查询文档详情
 * @method Models\DescribeDocSummaryListResponse DescribeDocSummaryList(Models\DescribeDocSummaryListRequest $req) 查询文档摘要列表
 * @method Models\DescribeKBResponse DescribeKB(Models\DescribeKBRequest $req) 查询知识库详情
 * @method Models\DescribeKBSummaryListResponse DescribeKBSummaryList(Models\DescribeKBSummaryListRequest $req) 查询知识库列表
 * @method Models\DescribeLabelResponse DescribeLabel(Models\DescribeLabelRequest $req) 查询标签详情
 * @method Models\DescribeLabelSummaryListResponse DescribeLabelSummaryList(Models\DescribeLabelSummaryListRequest $req) 查询标签列表
 * @method Models\DescribeLatestReleaseResponse DescribeLatestRelease(Models\DescribeLatestReleaseRequest $req) 拉取最新发布信息(包含发布时间、状态、渠道)
 * @method Models\DescribeMetricOverviewListResponse DescribeMetricOverviewList(Models\DescribeMetricOverviewListRequest $req) 查询看板总览KPI卡片数据，通过resource_type区分资源看板与业务看板域，返回各域KPI指标列表
 * @method Models\DescribeModelListResponse DescribeModelList(Models\DescribeModelListRequest $req) 查询模型列表
 * @method Models\DescribeMsgRecordCategoryListResponse DescribeMsgRecordCategoryList(Models\DescribeMsgRecordCategoryListRequest $req) 查询应用的消息记录分类树，返回分类及子分类、各分类下记录数量与操作权限
 * @method Models\DescribeMsgRecordListResponse DescribeMsgRecordList(Models\DescribeMsgRecordListRequest $req) 查询应用的对话消息记录列表，支持按渠道类型、反馈类型、意图、调用结果等条件过滤，并支持游标分页与按创建时间排序
 * @method Models\DescribeNodeBatchRunResponse DescribeNodeBatchRun(Models\DescribeNodeBatchRunRequest $req) DescribeNodeBatchRun
 * @method Models\DescribeNodeRunDetailResponse DescribeNodeRunDetail(Models\DescribeNodeRunDetailRequest $req) 查看工作流节点运行详情
 * @method Models\DescribePluginResponse DescribePlugin(Models\DescribePluginRequest $req) 获取插件详情
 * @method Models\DescribePluginSummaryListResponse DescribePluginSummaryList(Models\DescribePluginSummaryListRequest $req) 获取插件列表
 * @method Models\DescribePromptTemplateResponse DescribePromptTemplate(Models\DescribePromptTemplateRequest $req) 查询提示词模板详情
 * @method Models\DescribePromptTemplateCategoryListResponse DescribePromptTemplateCategoryList(Models\DescribePromptTemplateCategoryListRequest $req) 查询提示词模板分类列表
 * @method Models\DescribePromptTemplateLabelListResponse DescribePromptTemplateLabelList(Models\DescribePromptTemplateLabelListRequest $req) 查询提示词模板标签列表
 * @method Models\DescribePromptTemplateSummaryListResponse DescribePromptTemplateSummaryList(Models\DescribePromptTemplateSummaryListRequest $req) 查询提示词模板摘要列表
 * @method Models\DescribeQAResponse DescribeQA(Models\DescribeQARequest $req) 查询 QA 详情
 * @method Models\DescribeQASummaryListResponse DescribeQASummaryList(Models\DescribeQASummaryListRequest $req) 查询 QA 列表
 * @method Models\DescribeReleaseListResponse DescribeReleaseList(Models\DescribeReleaseListRequest $req) 发布记录列表
 * @method Models\DescribeReleaseSummaryResponse DescribeReleaseSummary(Models\DescribeReleaseSummaryRequest $req) 查询发布任务
 * @method Models\DescribeResourceSummaryResponse DescribeResourceSummary(Models\DescribeResourceSummaryRequest $req) 获取用户资源套餐和增值包用量信息
 * @method Models\DescribeResourceUsageListResponse DescribeResourceUsageList(Models\DescribeResourceUsageListRequest $req) 查询账号资源详情，返回当前各项资源的配额与用量；每条用量均带资源类型（ResourceType）与计量单位（ResourceUnit），覆盖 PU、知识库存储容量、成员、共享知识库、空间、应用、云盘、专属并发、专属TPM、专属算力、应用接口QPM 等资源
 * @method Models\DescribeSkillCategoryListResponse DescribeSkillCategoryList(Models\DescribeSkillCategoryListRequest $req) 查询 Skill 分类列表
 * @method Models\DescribeSkillDetailResponse DescribeSkillDetail(Models\DescribeSkillDetailRequest $req) 查询skill详情
 * @method Models\DescribeSkillReferenceListResponse DescribeSkillReferenceList(Models\DescribeSkillReferenceListRequest $req) 查询某个 Skill 被引用的详情列表（按 SkillRefType 分组：OpenClaw / cloud agent / 企业助手 agent） 鉴权：同 DescribeSkillDetail（能看该 Skill 即可查）
 * @method Models\DescribeSkillSummaryListResponse DescribeSkillSummaryList(Models\DescribeSkillSummaryListRequest $req) 查询 Skill 列表
 * @method Models\DescribeSpaceListResponse DescribeSpaceList(Models\DescribeSpaceListRequest $req) 获取空间列表
 * @method Models\DescribeSystemVariableListResponse DescribeSystemVariableList(Models\DescribeSystemVariableListRequest $req) 获取系统变量
 * @method Models\DescribeUsageDetailListResponse DescribeUsageDetailList(Models\DescribeUsageDetailListRequest $req) 查询资源调用时序明细，支持模型和插件两类资源，按时间顺序返回每条调用记录的详细信息
 * @method Models\DescribeUsageSummaryListResponse DescribeUsageSummaryList(Models\DescribeUsageSummaryListRequest $req) 查询资源用量聚合明细，支持模型、插件、平台三类资源，按空间/应用维度聚合展示调用次数、Token消耗等指标
 * @method Models\DescribeVariableResponse DescribeVariable(Models\DescribeVariableRequest $req) 获取参数变量
 * @method Models\DescribeVariableListResponse DescribeVariableList(Models\DescribeVariableListRequest $req) 获取参数变量列表
 * @method Models\DescribeWorkflowRunResponse DescribeWorkflowRun(Models\DescribeWorkflowRunRequest $req) 查询工作流运行详情
 * @method Models\DescribeWorkflowRunSummaryListResponse DescribeWorkflowRunSummaryList(Models\DescribeWorkflowRunSummaryListRequest $req) 查询工作流运行实例列表
 * @method Models\ExportQAResponse ExportQA(Models\ExportQARequest $req) 异步导出 QA
 * @method Models\FavoritePluginResponse FavoritePlugin(Models\FavoritePluginRequest $req) 收藏插件
 * @method Models\FavoritePromptTemplateResponse FavoritePromptTemplate(Models\FavoritePromptTemplateRequest $req) 收藏提示词模板
 * @method Models\FavoriteSkillResponse FavoriteSkill(Models\FavoriteSkillRequest $req) 收藏skill
 * @method Models\ImportDocListResponse ImportDocList(Models\ImportDocListRequest $req) 批量导入文档
 * @method Models\ModifyAgentResponse ModifyAgent(Models\ModifyAgentRequest $req) 修改Agent配置信息
 * @method Models\ModifyAppResponse ModifyApp(Models\ModifyAppRequest $req) 修改应用
 * @method Models\ModifyAppTriggerResponse ModifyAppTrigger(Models\ModifyAppTriggerRequest $req) ModifyAppTrigger
 * @method Models\ModifyCategoryResponse ModifyCategory(Models\ModifyCategoryRequest $req) 修改分类
 * @method Models\ModifyChannelResponse ModifyChannel(Models\ModifyChannelRequest $req) 修改渠道（支持修改备注与企微机器人渠道回调机器人ID）
 * @method Models\ModifyConflictQAResponse ModifyConflictQA(Models\ModifyConflictQARequest $req) 修改冲突问
 * @method Models\ModifyConversationResponse ModifyConversation(Models\ModifyConversationRequest $req) 修改会话信息
 * @method Models\ModifyDocResponse ModifyDoc(Models\ModifyDocRequest $req) 修改单个文档
 * @method Models\ModifyDocListResponse ModifyDocList(Models\ModifyDocListRequest $req) 批量修改文档
 * @method Models\ModifyKBResponse ModifyKB(Models\ModifyKBRequest $req) 修改知识库
 * @method Models\ModifyLabelResponse ModifyLabel(Models\ModifyLabelRequest $req) 修改标签
 * @method Models\ModifyMessageRecordFeedbackResponse ModifyMessageRecordFeedback(Models\ModifyMessageRecordFeedbackRequest $req) 修改消息记录反馈
 * @method Models\ModifyMsgRecordCategoryResponse ModifyMsgRecordCategory(Models\ModifyMsgRecordCategoryRequest $req) 修改指定消息记录分类的名称
 * @method Models\ModifyPluginResponse ModifyPlugin(Models\ModifyPluginRequest $req) 修改插件
 * @method Models\ModifyPromptTemplateResponse ModifyPromptTemplate(Models\ModifyPromptTemplateRequest $req) 修改提示词模板
 * @method Models\ModifyQAResponse ModifyQA(Models\ModifyQARequest $req) 修改单个 QA
 * @method Models\ModifyQAListResponse ModifyQAList(Models\ModifyQAListRequest $req) 批量修改 QA
 * @method Models\ModifySkillResponse ModifySkill(Models\ModifySkillRequest $req) Skill修改
 * @method Models\ModifySpaceResponse ModifySpace(Models\ModifySpaceRequest $req) 编辑空间
 * @method Models\ModifyVariableResponse ModifyVariable(Models\ModifyVariableRequest $req) 更新参数变量
 * @method Models\PauseAppTriggerResponse PauseAppTrigger(Models\PauseAppTriggerRequest $req) PauseAppTrigger
 * @method Models\ReadMCPResourceResponse ReadMCPResource(Models\ReadMCPResourceRequest $req) 读取 MCP UI 资源（HTML），供前端 iframe 加载 MCP App 界面
 * @method Models\ReleaseSkillResponse ReleaseSkill(Models\ReleaseSkillRequest $req) 上架skill
 * @method Models\ResetConversationResponse ResetConversation(Models\ResetConversationRequest $req) 该接口用于重置会话上下文。会话上下文重置后，对话处理中不会携带重置前的历史对话内容
 * @method Models\ResumeAppTriggerResponse ResumeAppTrigger(Models\ResumeAppTriggerRequest $req) ResumeAppTrigger
 * @method Models\ResumeWorkflowRunResponse ResumeWorkflowRun(Models\ResumeWorkflowRunRequest $req) 继续运行等待输入的工作流异步运行实例
 * @method Models\RetryReleaseResponse RetryRelease(Models\RetryReleaseRequest $req) 重试发布(发布暂停之后再次重新发布)
 * @method Models\RollbackReleaseResponse RollbackRelease(Models\RollbackReleaseRequest $req) 回滚发布
 * @method Models\RunAppTriggerNowResponse RunAppTriggerNow(Models\RunAppTriggerNowRequest $req) RunAppTriggerNow
 * @method Models\SaveWorkflowDebugContextResponse SaveWorkflowDebugContext(Models\SaveWorkflowDebugContextRequest $req) SaveWorkflowDebugContext
 * @method Models\SaveWorkflowToolNodeOutputResponse SaveWorkflowToolNodeOutput(Models\SaveWorkflowToolNodeOutputRequest $req) SaveWorkflowToolNodeOutput
 * @method Models\SearchKnowledgeResponse SearchKnowledge(Models\SearchKnowledgeRequest $req) 知识检索
 * @method Models\StopWorkflowRunListResponse StopWorkflowRunList(Models\StopWorkflowRunListRequest $req) 批量停止正在进行的工作流运行实例。
 * @method Models\UnfavoritePluginResponse UnfavoritePlugin(Models\UnfavoritePluginRequest $req) 取消收藏插件
 * @method Models\UnfavoritePromptTemplateResponse UnfavoritePromptTemplate(Models\UnfavoritePromptTemplateRequest $req) 取消收藏提示词模板
 * @method Models\UnfavoriteSkillResponse UnfavoriteSkill(Models\UnfavoriteSkillRequest $req) 取消收藏skill
 */

class AdpClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "adp.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "adp";

    /**
     * @var string
     */
    protected $version = "2026-05-20";

    /**
     * @param Credential $credential
     * @param string $region
     * @param ClientProfile|null $profile
     * @throws TencentCloudSDKException
     */
    function __construct($credential, $region, $profile=null)
    {
        parent::__construct($this->endpoint, $this->version, $credential, $region, $profile);
    }

    public function returnResponse($action, $response)
    {
        $respClass = "TencentCloud"."\\".ucfirst("adp")."\\"."V20260520\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
