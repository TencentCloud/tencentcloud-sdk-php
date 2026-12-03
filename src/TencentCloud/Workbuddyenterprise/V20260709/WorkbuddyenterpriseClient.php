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

namespace TencentCloud\Workbuddyenterprise\V20260709;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Workbuddyenterprise\V20260709\Models as Models;

/**
 * @method Models\BindExternalAgentResponse BindExternalAgent(Models\BindExternalAgentRequest $req) 把外部 agent 绑定到某 managed agent
 * @method Models\CreateAgentResponse CreateAgent(Models\CreateAgentRequest $req) 创建一个新的 Managed Agent，同时自动生成 default 版本。配置采用 Manifest v2.0。

Manifest v2.0结构见数据结构 AgentManifest，字段明细与校验规则见[《Agent Manifest 字段说明》](https://cloud.tencent.com/document/product/1831/139534)。
 * @method Models\CreateAgentSessionResponse CreateAgentSession(Models\CreateAgentSessionRequest $req) 为指定 Agent 创建新的会话，返回会话 ID 和聊天凭证。
 * @method Models\CreateAgentVersionResponse CreateAgentVersion(Models\CreateAgentVersionRequest $req) 完全新建版本：外部准备完整 Manifest 后直接传入，不引用任何已有版本。
Manifest v2.0结构见数据结构 AgentManifest，字段明细与校验规则见[《Agent Manifest 字段说明》](https://cloud.tencent.com/document/product/1831/139534)。
 * @method Models\CreateAgentVersionFromSourceResponse CreateAgentVersionFromSource(Models\CreateAgentVersionFromSourceRequest $req) 基于源版本创建新版本：Manifest / Model / Description 传入即整体覆盖，未传则沿用源版本。
 * @method Models\CreateScheduledTaskResponse CreateScheduledTask(Models\CreateScheduledTaskRequest $req) 创建自动化任务。AgentConfig 由上游传入，managed-agent 仅做协议透传。
 * @method Models\DeleteAgentResponse DeleteAgent(Models\DeleteAgentRequest $req) 删除指定的 Agent 及其所有版本。删除后不可恢复。
 * @method Models\DeleteScheduledTaskResponse DeleteScheduledTask(Models\DeleteScheduledTaskRequest $req) 删除指定的自动化任务。删除后不可恢复。
 * @method Models\DeleteSessionArtifactListResponse DeleteSessionArtifactList(Models\DeleteSessionArtifactListRequest $req) 删除指定的物料，删除后不可恢复。
 * @method Models\DescribeAgentResponse DescribeAgent(Models\DescribeAgentRequest $req) 查询单个 Agent 的详细信息，包括基础配置和路由配置。
 * @method Models\DescribeAgentListResponse DescribeAgentList(Models\DescribeAgentListRequest $req) 查询当前企业的 Agent 列表，支持分页、过滤和排序。
 * @method Models\DescribeAgentSessionResponse DescribeAgentSession(Models\DescribeAgentSessionRequest $req) 查询单个 Agent 会话详情：返回会话基础信息（会话名称 / Agent / 版本 / 状态 / 来源 / 发起人）与可用的聊天接入点列表（EndpointSet）。数据面鉴权走 DescribeUserAccessToken 的用户级访问令牌。
 * @method Models\DescribeAgentSessionListResponse DescribeAgentSessionList(Models\DescribeAgentSessionListRequest $req) 分页查询企业下所有会话（跨 Agent）：支持按 SessionId / Status / AgentId / UserId 过滤，按创建 / 更新时间排序，返回会话摘要列表。
 * @method Models\DescribeAgentVersionResponse DescribeAgentVersion(Models\DescribeAgentVersionRequest $req) 查询单个版本的详细信息，包括 Manifest、Model、状态等。
 * @method Models\DescribeAgentVersionListResponse DescribeAgentVersionList(Models\DescribeAgentVersionListRequest $req) 查询指定 Agent 下的版本列表，支持分页和版本类型过滤。
 * @method Models\DescribeBuiltinModelListResponse DescribeBuiltinModelList(Models\DescribeBuiltinModelListRequest $req) 查询当前企业的内置模型列表，支持分页与过滤，内置模型由平台预置，企业可按需启用/停用。过滤字段支持：ModelId（模型ID，模糊）、Name（模型名称，模糊）、Vendor（供应商，模糊）、Status（状态，精确：enabled/disabled）。出参中的 SupportsThinking、ThinkingLevels、DefaultThinkingLevel、CanDisableThinking 描述模型的思考能力，用于配置 Agent 版本 Manifest 中的 thinking。
 * @method Models\DescribeConnectorListResponse DescribeConnectorList(Models\DescribeConnectorListRequest $req) 查询指定企业下的连接器列表（PageNumber/PageSize 分页，支持名称模糊与状态、来源过滤）。
 * @method Models\DescribeExpertListResponse DescribeExpertList(Models\DescribeExpertListRequest $req) 分页查询 Expert 列表，支持关键词、分类、发布状态过滤。
 * @method Models\DescribeExternalAgentResponse DescribeExternalAgent(Models\DescribeExternalAgentRequest $req) 查询某 managed agent 绑定的单个外部 agent 详情
 * @method Models\DescribeExternalAgentListResponse DescribeExternalAgentList(Models\DescribeExternalAgentListRequest $req) 列某 managed agent 绑定的外部 agent 列表
 * @method Models\DescribeMessageEventListResponse DescribeMessageEventList(Models\DescribeMessageEventListRequest $req) 按 Session 分页查询消息事件
 * @method Models\DescribeScheduledTaskResponse DescribeScheduledTask(Models\DescribeScheduledTaskRequest $req) 查询单个自动化任务的详细信息。
 * @method Models\DescribeScheduledTaskListResponse DescribeScheduledTaskList(Models\DescribeScheduledTaskListRequest $req) 分页查询自动化任务列表，支持按任务名称、状态、Agent 过滤。
 * @method Models\DescribeScheduledTaskLogResponse DescribeScheduledTaskLog(Models\DescribeScheduledTaskLogRequest $req) 查询单条自动化任务执行日志的详细信息。
 * @method Models\DescribeScheduledTaskLogListResponse DescribeScheduledTaskLogList(Models\DescribeScheduledTaskLogListRequest $req) 分页查询自动化任务执行日志列表，支持状态和时间范围过滤，可选返回聚合统计。
 * @method Models\DescribeSessionArtifactDownloadUrlResponse DescribeSessionArtifactDownloadUrl(Models\DescribeSessionArtifactDownloadUrlRequest $req) 获取会话物料下载链接。
 * @method Models\DescribeSessionArtifactListResponse DescribeSessionArtifactList(Models\DescribeSessionArtifactListRequest $req) 分页查询会话物料列表。
 * @method Models\DescribeSkillListResponse DescribeSkillList(Models\DescribeSkillListRequest $req) 分页查询 Skill 列表，支持关键词、分类、发布状态过滤。
 * @method Models\DescribeUserAccessTokenResponse DescribeUserAccessToken(Models\DescribeUserAccessTokenRequest $req) 根据调用者的 Uin / SubAccountUin 调用 OneID 换取用户级 access_token。换取到的 token 是 OneID 用户身份的短期凭证，供调用方以用户身份访问 OneID 开平接口。默认开启 JIT，SubAccountUin 不存在时自动在目标企业下创建影子用户。
 * @method Models\MigrateAgentSessionResponse MigrateAgentSession(Models\MigrateAgentSessionRequest $req) 将指定会话迁移到目标版本。SessionID / RuntimeID 保持不变，通过 AgentOS UpdateSession 在原沙箱上更新 manifest 到新版本；AgentId 必须与原 Session 一致（禁止跨 Agent 迁移）；ChatToken 复用旧值不轮转。
 * @method Models\ModifyAgentResponse ModifyAgent(Models\ModifyAgentRequest $req) 修改 Agent 基础信息（名称、描述、头像）。AgentName / Description / AvatarUrl 均为可选，仅传递需要更新的字段。
 * @method Models\ModifyAgentA2AConfigResponse ModifyAgentA2AConfig(Models\ModifyAgentA2AConfigRequest $req) 修改 Agent 的 A2A 配置。A2AEnabled 是 Agent 级唯一开关，与具体版本和流量分发策略无关。
 * @method Models\ModifyAgentRoutingResponse ModifyAgentRouting(Models\ModifyAgentRoutingRequest $req) 覆盖式写入 Agent 路由配置（版本权重）。所有 VersionId 必须属于同一 Agent 且未弃用；允许空数组（下线 Agent 对外流量）；非空时权重总和须等于 1。
 * @method Models\ModifyAgentVersionResponse ModifyAgentVersion(Models\ModifyAgentVersionRequest $req) 原地更新 default 或 test 版本的 Manifest / Model / Description / SandboxTemplateId / ConnectorSet，五个可选字段至少提供一个。ConnectorSet 为全量覆盖语义：缺省表示不改动连接器绑定；空数组表示解绑全部连接器。
Manifest v2.0结构见数据结构 AgentManifest，字段明细与校验规则见[《Agent Manifest 字段说明》](https://cloud.tencent.com/document/product/1831/139534)。
 * @method Models\ModifyScheduledTaskResponse ModifyScheduledTask(Models\ModifyScheduledTaskRequest $req) 部分更新自动化任务配置（Patch 语义：仅传递需要更新的字段），支持启停状态切换。
 * @method Models\TriggerScheduledTaskResponse TriggerScheduledTask(Models\TriggerScheduledTaskRequest $req) 手动触发一次自动化任务执行，返回执行日志 ID。
 * @method Models\UnbindExternalAgentResponse UnbindExternalAgent(Models\UnbindExternalAgentRequest $req) 解除外部 agent 与 managed agent 的绑定
 */

class WorkbuddyenterpriseClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "workbuddyenterprise.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "workbuddyenterprise";

    /**
     * @var string
     */
    protected $version = "2026-07-09";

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
        $respClass = "TencentCloud"."\\".ucfirst("workbuddyenterprise")."\\"."V20260709\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
