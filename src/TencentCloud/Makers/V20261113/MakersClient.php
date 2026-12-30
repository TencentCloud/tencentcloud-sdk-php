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

namespace TencentCloud\Makers\V20261113;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Makers\V20261113\Models as Models;

/**
 * @method Models\BindDatabaseResponse BindDatabase(Models\BindDatabaseRequest $req) 把 READY 的库绑到同站点项目。下次部署按别名注入 {Alias}_URL、{Alias}_PUBLISHABLE_KEY、{Alias}_SECRET_KEY。别名缺省 MY_PG。
 * @method Models\BindKVNamespaceToProjectResponse BindKVNamespaceToProject(Models\BindKVNamespaceToProjectRequest $req) 将当前账号和站点下的新 KV 命名空间按变量名绑定到同站点的存活项目；不接受旧 KV 命名空间。成功时无业务返回字段。
 * @method Models\BlockProjectResponse BlockProject(Models\BlockProjectRequest $req) 封禁或解封当前账号指定站点下的项目及域名。Status 支持 Ban或Normal。
 * @method Models\CancelDeploymentResponse CancelDeployment(Models\CancelDeploymentRequest $req) 取消 Pending 或 Process 状态的部署。
 * @method Models\CreateDatabaseResponse CreateDatabase(Models\CreateDatabaseRequest $req) 创建平台托管 PostgreSQL。同步完成，成功时 Status 为 READY。库地域用 DatabaseRegion，不能用公共参数 Region。可选在就绪后绑定到项目。
 * @method Models\CreateDeploymentResponse CreateDeployment(Models\CreateDeploymentRequest $req) 创建部署。上传制品时 ViaMeta 和 Provider 传 Upload，TempBucketPath 传已上传对象的路径。
 * @method Models\CreateEnvironmentResponse CreateEnvironment(Models\CreateEnvironmentRequest $req) 为项目创建自定义环境（Custom 类型）。可指定环境标识 Slug、关联 Git 分支、自动部署开关及环境专属环境变量。自定义环境数量受站点套餐限制，免费版不支持；分支规则不能与项目内其他环境重叠。
 * @method Models\CreateEventSubscriptionsResponse CreateEventSubscriptions(Models\CreateEventSubscriptionsRequest $req) 在站点下创建事件订阅，项目部署、项目变更、域名变更等事件发生时按通知方式推送。每个站点每种通知方式只能创建一个订阅。Webhook 方式需提供推送地址，推送时通过 WebhookToken 供接收方校验来源，未指定时自动生成。
 * @method Models\CreateKVNamespaceResponse CreateKVNamespace(Models\CreateKVNamespaceRequest $req) 在显式指定的站点创建新 KV 命名空间，返回其 NamespaceId；创建时不可传入 NamespaceId。
 * @method Models\CreateProjectResponse CreateProject(Models\CreateProjectRequest $req) 创建项目。上传制品时 Provider 传 Upload，Channel 传 Custom。
 * @method Models\CreateTenantTokenResponse CreateTenantToken(Models\CreateTenantTokenRequest $req) 为租户签发子 API Token（Type 为 tenant）。子 Token 只能访问 TenantId 相同的项目。同一租户只有一个子 Token，再次签发会按新的 Expired 续期并返回同一个 Token。可用 DeleteTokens 接口按 TenantId 删除。
 * @method Models\CreateZoneCustomDomainResponse CreateZoneCustomDomain(Models\CreateZoneCustomDomainRequest $req) 把一个自定义域名绑到项目的指定环境。
 * @method Models\DeleteDatabaseResponse DeleteDatabase(Models\DeleteDatabaseRequest $req) 删除平台托管 PostgreSQL。已经是 DELETED 时直接成功。MIGRATING 时拒绝。
 * @method Models\DeleteEnvironmentResponse DeleteEnvironment(Models\DeleteEnvironmentRequest $req) 删除项目的自定义环境，内置环境（Production、Preview）不可删除。删除后该环境下的部署记录归入 Preview 环境；仅作用于该环境的环境变量被删除，多环境共享的变量仅移除该环境作用域。
 * @method Models\DeleteEventSubscriptionsResponse DeleteEventSubscriptions(Models\DeleteEventSubscriptionsRequest $req) 批量删除站点下的事件订阅，单次最多 100 个，重复 ID 自动去重。任一订阅不存在或不属于该站点时整批不删除并返回错误。
 * @method Models\DeleteKVNamespaceResponse DeleteKVNamespace(Models\DeleteKVNamespaceRequest $req) 删除指定站点内已无项目绑定的新 KV 命名空间。仍被任何项目绑定时返回 ResourceInUse.KVNamespaceBound，须先解除全部绑定；不支持 Force 参数，不级联解绑。命名空间不存在时返回错误，不按删除成功处理。成功时无业务返回字段。
 * @method Models\DeleteKVRecordResponse DeleteKVRecord(Models\DeleteKVRecordRequest $req) 按完整键名删除单条记录，成功时无业务返回字段。已确认键不存在也视为成功；命名空间不存在、无权限或服务出错不视为成功。
 * @method Models\DeletePlatformMiddlewareResponse DeletePlatformMiddleware(Models\DeletePlatformMiddlewareRequest $req) 删除平台请求中间件
 * @method Models\DeleteProjectResponse DeleteProject(Models\DeleteProjectRequest $req) 删除项目。进行中的构建会阻止删除。
 * @method Models\DeleteProjectCustomDomainsResponse DeleteProjectCustomDomains(Models\DeleteProjectCustomDomainsRequest $req) 按域名解绑项目的自定义域名。
 * @method Models\DeleteProjectEnvsResponse DeleteProjectEnvs(Models\DeleteProjectEnvsRequest $req) 按 EnvVars 删除环境变量。按 Id 或 Key 匹配。Value 必填但不参与匹配，可传任意值。
 * @method Models\DeleteTokensResponse DeleteTokens(Models\DeleteTokensRequest $req) 按 TokenId 删除 API Token，或按 TenantId 作废该租户下的全部子 Token。TokenIds、TenantId 至少传一个。没有匹配的 Token 时返回 FailedOperation。
 * @method Models\DescribeAgentMetricsByZoneResponse DescribeAgentMetricsByZone(Models\DescribeAgentMetricsByZoneRequest $req) 查询站点维度 Agent 调用、模型调用、错误率、平均耗时、Token 消耗 KPI 概览、时序图表及按项目分页明细。
 * @method Models\DescribeBlobStatsResponse DescribeBlobStats(Models\DescribeBlobStatsRequest $req) 查询站点或指定项目下 Blob 的读写请求次数、上下行流量时序以及存储容量快照曲线。
 * @method Models\DescribeCloudFunctionMetricsResponse DescribeCloudFunctionMetrics(Models\DescribeCloudFunctionMetricsRequest $req) 查询云函数或 Agent 的调用次数、执行时长、内存占用、资源使用量、状态码分布、错误率与路径 Top 时序数据。
 * @method Models\DescribeCloudFunctionProjectRequestCountResponse DescribeCloudFunctionProjectRequestCount(Models\DescribeCloudFunctionProjectRequestCountRequest $req) 查询指定时间范围内站点下各项目的云函数或 Agent 请求总数，按请求数倒序返回最多 1000 个项目。
 * @method Models\DescribeCosTempTokenResponse DescribeCosTempToken(Models\DescribeCosTempTokenRequest $req) 获取上传制品用的 COS 桶、地域、目标路径和临时密钥。
 * @method Models\DescribeDatabaseBindingsResponse DescribeDatabaseBindings(Models\DescribeDatabaseBindingsRequest $req) 列出某库已绑定的项目，按绑定时间降序。
 * @method Models\DescribeDatabaseDetailResponse DescribeDatabaseDetail(Models\DescribeDatabaseDetailRequest $req) 查询单个平台托管 PostgreSQL。不存在或不属于当前账号时返回 InvalidParameter。
 * @method Models\DescribeDatabaseObjectsResponse DescribeDatabaseObjects(Models\DescribeDatabaseObjectsRequest $req) 列出 public 下的表和视图。库必须 READY。
 * @method Models\DescribeDatabaseQuotaResponse DescribeDatabaseQuota(Models\DescribeDatabaseQuotaRequest $req) 查询账号库数配额。Used 按 AppId 统计未删除的库。Limit 由入参 Plan 决定，缺省 plan-free。
 * @method Models\DescribeDatabasesResponse DescribeDatabases(Models\DescribeDatabasesRequest $req) 列出该 AppId 下未删除的库，按创建时间降序。不传 PageSize 时返回全部。
 * @method Models\DescribeDeploymentLogResponse DescribeDeploymentLog(Models\DescribeDeploymentLogRequest $req) 返回构建日志的访问地址。
 * @method Models\DescribeDeploymentsResponse DescribeDeployments(Models\DescribeDeploymentsRequest $req) 查询项目的部署记录。
 * @method Models\DescribeEnvironmentsResponse DescribeEnvironments(Models\DescribeEnvironmentsRequest $req) 查询项目下的环境，含内置 Production、Preview 和自定义环境。
 * @method Models\DescribeEventSubscriptionsResponse DescribeEventSubscriptions(Models\DescribeEventSubscriptionsRequest $req) 分页查询站点下的事件订阅，支持按项目、事件类型、通知方式和启用状态筛选，按订阅 ID 升序返回。
 * @method Models\DescribeKVBindingsResponse DescribeKVBindings(Models\DescribeKVBindingsRequest $req) 查询当前账号在指定站点的新 KV 项目绑定。省略所有过滤条件时列出本站新 KV 的绑定；同时传入 NamespaceId 和 ProjectId 时取交集。按 ProjectId 查询时，项目校验可能返回 ResourceNotFound。
 * @method Models\DescribeKVKeysResponse DescribeKVKeys(Models\DescribeKVKeysRequest $req) 在指定命名空间内分页列出键名，可按前缀过滤；不返回值。NextCursor 为空字符串时停止翻页。
 * @method Models\DescribeKVNamespacesResponse DescribeKVNamespaces(Models\DescribeKVNamespacesRequest $req) 查询当前账号在指定站点的新 KV 命名空间。省略所有过滤条件时列出本站新 KV；同时传入 NamespaceId 和 Name 时取交集，Name 精确相等，不支持 LIKE 模糊匹配。
 * @method Models\DescribeKVRecordResponse DescribeKVRecord(Models\DescribeKVRecordRequest $req) 按完整键名读取单条记录。仅确认键不存在时返回 Found=false、Value=null；无权限、命名空间不存在或服务出错均不算缺键。
 * @method Models\DescribePlatformMiddlewareResponse DescribePlatformMiddleware(Models\DescribePlatformMiddlewareRequest $req) 查询平台请求中间件。
 * @method Models\DescribePlatformMiddlewareEnvsResponse DescribePlatformMiddlewareEnvs(Models\DescribePlatformMiddlewareEnvsRequest $req) 查询指定工作空间（站点）下平台请求中间件的环境变量列表，按创建时间倒序。加密变量的 Value 固定返回空字符串；环境变量注入到 fetch(request, env, ctx) 的 env 上，最多 64 个。
 * @method Models\DescribePlatformMiddlewareKvBindsResponse DescribePlatformMiddlewareKvBinds(Models\DescribePlatformMiddlewareKvBindsRequest $req) 查询指定工作空间（站点）下平台请求中间件的 KV 命名空间绑定列表。绑定变量名会以 js_binding 注入运行时成为全局变量，供中间件脚本调用 KV 方法；NamespaceId 即其它 KV 接口里的 OeKvNsId。
 * @method Models\DescribePlatformMiddlewareTokenResponse DescribePlatformMiddlewareToken(Models\DescribePlatformMiddlewareTokenRequest $req) 查询平台中间件上传Token。
 * @method Models\DescribeProjectDatabasesResponse DescribeProjectDatabases(Models\DescribeProjectDatabasesRequest $req) 列出某项目已绑定的库，按绑定时间降序。已删除的库不出现。
 * @method Models\DescribeProjectEnvsResponse DescribeProjectEnvs(Models\DescribeProjectEnvsRequest $req) 查询项目环境变量。不传 Env 时返回全部作用域。
 * @method Models\DescribeProjectsResponse DescribeProjects(Models\DescribeProjectsRequest $req) 分页查询站点下的项目。Offset 是页码偏移，后端按 Offset * Limit 跳过。
 * @method Models\DescribeTimingFunctionAnalysisDataResponse DescribeTimingFunctionAnalysisData(Models\DescribeTimingFunctionAnalysisDataRequest $req) 查询站点或项目下边缘函数的执行次数、CPU 耗时、挂钟耗时及分位时序数据。
 * @method Models\DescribeTimingFunctionRequestCountDataResponse DescribeTimingFunctionRequestCountData(Models\DescribeTimingFunctionRequestCountDataRequest $req) 查询站点或项目下边缘函数总请求数、执行成功数与执行异常数三条时序曲线。
 * @method Models\DescribeTimingL7StatusCategoryDataResponse DescribeTimingL7StatusCategoryData(Models\DescribeTimingL7StatusCategoryDataRequest $req) 查询站点或指定项目下 1XX、2XX、3XX、4XX、5XX 五类 L7 状态码请求数时序曲线。
 * @method Models\DescribeZoneCustomDomainsResponse DescribeZoneCustomDomains(Models\DescribeZoneCustomDomainsRequest $req) 查询项目在站点下的自定义域名和预设域名。
 * @method Models\DescribeZoneL7AnalysisDataResponse DescribeZoneL7AnalysisData(Models\DescribeZoneL7AnalysisDataRequest $req) 查询 Makers 站点级 L7 访问时序数据（流量、请求数、带宽），后台自动合并泛域名与非泛域名用量。
 * @method Models\ExecuteDatabaseStatementResponse ExecuteDatabaseStatement(Models\ExecuteDatabaseStatementRequest $req) 通过客户本身的 admin 账号来执行 PostgreSQL 数据库的管理操作。
 * @method Models\ModifyDatabaseBindingResponse ModifyDatabaseBinding(Models\ModifyDatabaseBindingRequest $req) 修改已有绑定的别名。别名不变时直接成功。没有这条绑定返回 ResourceNotFound。
 * @method Models\ModifyDomainHttpConfigResponse ModifyDomainHttpConfig(Models\ModifyDomainHttpConfigRequest $req) 修改域名的 HTTP 配置，包括 IPv6、HTTP/2、OCSP 装订、强制 HTTPS 跳转与 HSTS。未传的配置项保持原值。
 * @method Models\ModifyEnvironmentResponse ModifyEnvironment(Models\ModifyEnvironmentRequest $req) 修改项目环境的名称、关联分支、自动部署开关或环境专属环境变量，通过 ProjectId + Slug 定位环境，Slug 不可修改。内置环境（Production、Preview）不允许修改名称；Production 始终自动部署，AutoDeploy 对其不生效。传入 EnvVars 时全量替换该环境下可见的环境变量。
 * @method Models\ModifyEventSubscriptionsResponse ModifyEventSubscriptions(Models\ModifyEventSubscriptionsRequest $req) 修改站点下已有事件订阅的项目范围、事件类型、推送地址、鉴权 Token 或启用状态，通过 SubscriptionId 定位订阅，通知方式不可修改。未传入的字段保持不变，ProjectIds、EventTypes 传入即整体替换；至少需要传入一个可修改字段。
 * @method Models\ModifyPlatformMiddlewareResponse ModifyPlatformMiddleware(Models\ModifyPlatformMiddlewareRequest $req) 修改平台请求中间件。
此接口无法直接上传文件或上传代码内容，正确步骤如下：

1. 先使用DescribePlatformMiddlewareToken查询腾讯云COS临时秘钥
2. 使用第一步的临时秘钥将中间件内容传至平台COS桶。
3. 调用此接口传入DescribePlatformMiddlewareToken返回的SourceKey和FileName。

否则此接口会报错。
 * @method Models\ModifyPlatformMiddlewareEnvsResponse ModifyPlatformMiddlewareEnvs(Models\ModifyPlatformMiddlewareEnvsRequest $req) 按完整目标列表全量覆盖本站点平台请求中间件的环境变量，最多 64 项；漏传的变量会被删除。保存成功后若中间件已发布，会从 COS 重读原文并重新编译下发 js_mod，不刷新泛域名。成功时返回与查询接口相同的 Envs 结构。
 * @method Models\ModifyPlatformMiddlewareKvBindsResponse ModifyPlatformMiddlewareKvBinds(Models\ModifyPlatformMiddlewareKvBindsRequest $req) 按完整目标列表全量覆盖本站点平台请求中间件的 KV 绑定，并刷新本站点全部平台泛域名；传空数组清空全部绑定。一个命名空间在同一站点只能绑定一次，变量名也不能重复。
 * @method Models\ModifyProjectResponse ModifyProject(Models\ModifyProjectRequest $req) 修改项目名称和构建配置。未传的字段保持原值。
 * @method Models\ModifyProjectEnvsResponse ModifyProjectEnvs(Models\ModifyProjectEnvsRequest $req) 按传入的 EnvVars 写入环境变量。
 * @method Models\ModifyZoneCustomDomainEnvResponse ModifyZoneCustomDomainEnv(Models\ModifyZoneCustomDomainEnvRequest $req) 把已绑定的自定义域名切到另一个环境。
 * @method Models\PutKVRecordResponse PutKVRecord(Models\PutKVRecordRequest $req) 写入单条文本记录；键已存在时覆盖其值。不支持设置过期时间。存储容量限制只阻止写入；同时达到写操作配额时优先返回 LimitExceeded.CreateKvStorageQuotaExceeded。成功时无业务返回字段。
 * @method Models\RevealDatabaseCredentialResponse RevealDatabaseCredential(Models\RevealDatabaseCredentialRequest $req) 下发 Data API 的 pk_、sk_ 和地址。库必须 READY。Scope 只接受 authenticator。不返回数据库密码。
 * @method Models\RevertDeploymentResponse RevertDeployment(Models\RevertDeploymentRequest $req) 把生产环境切到指定的历史部署：预设域名和 Production 自定义域名指向它，并设为当前生产版本。只能切到 Env 为 Production 且 Status 为 Success 的部署，否则返回 ResourceNotFound。
 * @method Models\RotateDatabaseCredentialResponse RotateDatabaseCredential(Models\RotateDatabaseCredentialRequest $req) 更新密钥信息 PUBLISHABLE_KEY ，SECRET_KEY，更新后旧密钥立即失效。项目需要重新部署才能更新到新的密钥，过程中访问会中断。
 * @method Models\UnbindDatabaseResponse UnbindDatabase(Models\UnbindDatabaseRequest $req) 删除一条数据库和项目的绑定。不删库、不删项目。没有这条绑定返回 ResourceNotFound。
 * @method Models\UnbindKVNamespaceFromProjectResponse UnbindKVNamespaceFromProject(Models\UnbindKVNamespaceFromProjectRequest $req) 解除指定站点内新 KV 命名空间与项目的绑定。两者均仍有效时，即使绑定已不存在，重复解绑也成功；项目校验可能返回 ResourceNotFound。解绑只修改管理面配置，不会实时撤销已部署版本的访问权；原部署需重新部署或刷新相关配置后才生效。成功时无业务返回字段。
 */

class MakersClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "makers.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "makers";

    /**
     * @var string
     */
    protected $version = "2026-11-13";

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
        $respClass = "TencentCloud"."\\".ucfirst("makers")."\\"."V20261113\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
