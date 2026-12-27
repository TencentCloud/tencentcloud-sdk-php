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

namespace TencentCloud\Tokenhub\V20260322;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Tokenhub\V20260322\Models as Models;

/**
 * @method Models\CreateApiKeyResponse CreateApiKey(Models\CreateApiKeyRequest $req) 创建 API 密钥。

创建一个新的 API 密钥，创建成功后返回 API 密钥 ID。需指定平台类型、绑定方式和初始状态。
 * @method Models\CreateEndpointResponse CreateEndpoint(Models\CreateEndpointRequest $req) <p>创建推理服务，并可指定所属企业空间。不传 WorkspaceId 时，推理服务会创建在账号默认空间。</p>
 * @method Models\CreateGlossaryResponse CreateGlossary(Models\CreateGlossaryRequest $req) 创建术语库。(单个用户默认最多可以创建50个术语库)

在当前应用下创建一个新的翻译术语库，用于自定义源语言到目标语言的术语映射。创建成功后返回术语库 ID，可通过该 ID 进一步管理术语条目。
 * @method Models\CreateGlossaryEntriesResponse CreateGlossaryEntries(Models\CreateGlossaryEntriesRequest $req) 批量创建术语条目。

在指定术语库下批量创建术语条目。单次最多创建 100 条。
单个术语库默认最多总共可以创建10000个术语对
 * @method Models\CreateLogUsageDetailExportResponse CreateLogUsageDetailExport(Models\CreateLogUsageDetailExportRequest $req) 创建 TokenHub / TokenPlan 调用明细的异步导出任务。

用于将调用明细导出为 CSV 文件，导出内容与 DescribeLogUsageDetail 列表一致（相同的筛选条件），并额外包含 is_postpaid（是否后付费）与 settlement_status（结算状态）两列。

任务创建成功后返回 ExportId，前端通过 DescribeLogUsageDetailExport 轮询任务状态，状态为 Completed 时返回下载链接（COS 签名地址，1 小时有效）。

约束说明：
- 可导出时间跨度上限为主题实际保留期（通过 DescribeLogUsageDetailExport 的 RetentionDays 获知），超出保留期的部分会被自动裁剪，并在响应中通过 Truncated 标记
- 若请求的时间范围完全早于保留期，返回 InvalidParameter
- 导出为异步任务，单次数据量较大时耗时为分钟级，请轮询获取结果
- 结算状态需调用 billing-api 查询，若其不可用则该列留空，不影响导出本身
 * @method Models\CreateTokenPlanApiKeysResponse CreateTokenPlanApiKeys(Models\CreateTokenPlanApiKeysRequest $req) 批量创建 TokenPlan APIKey。

传入名称前缀和数量，自动按 {ApiKeyName}-{序号} 格式生成名称（如 aaa-1, aaa-2）。允许同名。支持部分成功，最多 100 条。
 * @method Models\CreateTokenPlanTeamOrderAndBuyResponse CreateTokenPlanTeamOrderAndBuy(Models\CreateTokenPlanTeamOrderAndBuyRequest $req) 购买套餐（重新开通过期的套餐续费也通过该接口实现，需要额外传已过期套餐teamId。注：续费成功后套餐包总周期数（TotalCycles）会包含历史周期数，实际套餐包生效周期以生效时间（StartTime）和到期时间（ExpireTime）为准）。

发起 TokenPlan 套餐下单并完成支付，成功后返回大订单 ID 及关联的子订单、资源信息。
 * @method Models\DeleteApiKeyResponse DeleteApiKey(Models\DeleteApiKeyRequest $req) 删除指定的 API 密钥，同时清理关联的模型绑定关系。
 * @method Models\DeleteEndpointResponse DeleteEndpoint(Models\DeleteEndpointRequest $req) <p>删除推理服务。 删除指定的推理服务端点，操作不可逆。调用接口后，若通过 DescribeEndpoint 接口查询不到对应的端点，则表示删除成功。</p>
 * @method Models\DeleteGlossaryResponse DeleteGlossary(Models\DeleteGlossaryRequest $req) 删除术语库。

删除指定的术语库及其下所有术语条目。删除操作幂等，对不存在的术语库返回成功。调用接口后，若通过 DescribeGlossaries 接口查询不到对应术语库，则表示删除成功。
 * @method Models\DeleteGlossaryEntriesResponse DeleteGlossaryEntries(Models\DeleteGlossaryEntriesRequest $req) 批量删除术语条目。

在指定术语库下批量删除术语条目。单次最多删除 200 条。若术语库不存在或不属于当前应用，返回 ResourceNotFound 错误。
 * @method Models\DeleteTokenPlanApiKeyResponse DeleteTokenPlanApiKey(Models\DeleteTokenPlanApiKeyRequest $req) 删除 TokenPlan APIKey。

同时删除额度中心子额度包并通知网关清除缓存。
 * @method Models\DescribeApiKeyResponse DescribeApiKey(Models\DescribeApiKeyRequest $req) 根据 API 密钥 ID 或密钥值查询 API 密钥详情，返回明文密钥。ApiKeyId 和 ApiKey 至少需传入其一，优先使用 ApiKeyId。
 * @method Models\DescribeApiKeyListResponse DescribeApiKeyList(Models\DescribeApiKeyListRequest $req) <p>查询 API 密钥列表。

查询当前用户的 API 密钥列表，密钥值脱敏展示。支持分页、过滤和排序。</p>
 * @method Models\DescribeEndpointResponse DescribeEndpoint(Models\DescribeEndpointRequest $req) 查询推理服务详情。

根据推理服务 ID 查询推理服务的详细信息，包括计费信息、免费额度、API 调用地址等。
 * @method Models\DescribeGlossariesResponse DescribeGlossaries(Models\DescribeGlossariesRequest $req) 查询术语库列表。

查询当前应用下的术语库列表。支持分页、过滤和排序。
 * @method Models\DescribeGlossaryEntriesResponse DescribeGlossaryEntries(Models\DescribeGlossaryEntriesRequest $req) 查询术语条目列表。

查询指定术语库下的术语条目。支持分页。
 * @method Models\DescribeModelCapabilityListResponse DescribeModelCapabilityList(Models\DescribeModelCapabilityListRequest $req) 查询模型能力列表。

支持查询所有能力或指定模型的能力列表，支持分页。
 * @method Models\DescribeModelEndpointListResponse DescribeModelEndpointList(Models\DescribeModelEndpointListRequest $req) 查询模型接入点列表。

以模型为基准展示所有在线文本类型模型的接入点概览，支持按状态、计费方式、创建来源等条件筛选，使用 Offset/Limit 分页。支持按 Scope、WorkspaceId 控制查询范围。
 * @method Models\DescribeModelListResponse DescribeModelList(Models\DescribeModelListRequest $req) <p>查询模型列表。

支持按模型 ID、模型名称等条件筛选，支持分页和排序。</p>
 * @method Models\DescribeModelQuotaResponse DescribeModelQuota(Models\DescribeModelQuotaRequest $req) 查询指定模型的 TPM 和 QPM 配额上限。
 * @method Models\DescribeTokenPlanResponse DescribeTokenPlan(Models\DescribeTokenPlanRequest $req) 查询 TokenPlan 套餐详情。

返回套餐基本信息及额度中心主额度包余量。
 * @method Models\DescribeTokenPlanApiKeyResponse DescribeTokenPlanApiKey(Models\DescribeTokenPlanApiKeyRequest $req) 查询 TokenPlan APIKey 详情。

返回 APIKey 完整信息（含明文密钥）及子额度包余量。
 * @method Models\DescribeTokenPlanApiKeyListResponse DescribeTokenPlanApiKeyList(Models\DescribeTokenPlanApiKeyListRequest $req) 查询 TokenPlan APIKey 列表。

返回指定套餐下的 APIKey 列表，密钥已脱敏。主账号可查看全部，子账号仅可查看自己创建的。
 * @method Models\DescribeTokenPlanApiKeySecretResponse DescribeTokenPlanApiKeySecret(Models\DescribeTokenPlanApiKeySecretRequest $req) 查询 TokenPlan APIKey 密钥（明文）。

返回指定 APIKey 的明文密钥值，请妥善保管。
 * @method Models\DescribeTokenPlanApiKeyUsageDetailResponse DescribeTokenPlanApiKeyUsageDetail(Models\DescribeTokenPlanApiKeyUsageDetailRequest $req) 查询 TokenPlan APIKey 调用明细。

从 CLS 日志服务查询套餐下的调用明细，按 team_id 过滤，支持游标分页。
 * @method Models\DescribeTokenPlanListResponse DescribeTokenPlanList(Models\DescribeTokenPlanListRequest $req) 查询 TokenPlan 套餐列表。

支持分页、过滤和排序。主账号可查看全部，子账号仅可查看自己创建的。返回结果包含每个套餐关联的额度中心主额度包详情。
 * @method Models\DescribeTokenPlanPersonalPackageResponse DescribeTokenPlanPersonalPackage(Models\DescribeTokenPlanPersonalPackageRequest $req) 查询个人版套餐详情。

查询指定产品类型的个人版 Token Plan 套餐状态、额度及续费信息。
 * @method Models\DescribeUsageRankListResponse DescribeUsageRankList(Models\DescribeUsageRankListRequest $req) <p>查询用量排行列表。

指标族（MetricType）
- `tokens`（默认）：Token 用量统计。支持 Dimension = apikey / endpoint / model。
  返回指标：TotalToken（总）/ InputTotalToken（输入）/ OutputTotalToken（输出）/ CacheTotalToken（读缓存）。
- `search`：联网搜索用量统计。支持 Dimension = apikey / endpoint / model。
  返回指标：SearchRequestCount（搜索请求数）/ SearchCount（搜索引擎调用次数）。
- `apikey_usage`：APIKey 锚定用量统计（某 APIKey 下按模型或接入点展开）。支持 Dimension = endpoint / model。
  返回指标：TotalToken（总 Token）/ InputTotalToken（输入 Token）/ OutputTotalToken（输出 Token）/ CacheTotalToken（读缓存）/ RequestCount（请求次数）/ SuccessCount（成功次数）。

响应内容
- MetricType 字段用于切换指标族，响应回显 MetricType 与 MetricKeys。
- TotalStats：时间窗内全部对象的整段聚合值。
- PageStats：当前翻页内对象的整段聚合值。
- TopList：按MetricKeys[0]降序的对象列表，含整段聚合值与逐时间点曲线。</p>
 * @method Models\ModifyApiKeyBindingsResponse ModifyApiKeyBindings(Models\ModifyApiKeyBindingsRequest $req) 更新 API 密钥绑定。

更新 API 密钥的绑定关系和绑定类型。BindType 为 all 时 Bindings 必须为空，BindType含 custom 时 Bindings 为绑定列表。
 * @method Models\ModifyApiKeyInfoResponse ModifyApiKeyInfo(Models\ModifyApiKeyInfoRequest $req) 更新 API 密钥信息。

更新 API 密钥的备注信息、 IP 白名单和 Token 限额（修改限额推荐使用QuotaDesired参数）。所有可选参数不传表示不修改。
 * @method Models\ModifyApiKeyStatusResponse ModifyApiKeyStatus(Models\ModifyApiKeyStatusRequest $req) 更新 API 密钥的启用或禁用状态。
 * @method Models\ModifyEndpointResponse ModifyEndpoint(Models\ModifyEndpointRequest $req) <p>修改推理服务。

修改推理服务的属性，支持修改服务名称、QPM/TPM 限流上限、TPM 包续费设置、智能路由开关和手动重试 TPM 购买。

注意事项：
- 不支持通过本接口切换计费类型（ChargeType），计费类型仅可在创建推理服务（CreateEndpoint）时指定。
- 不支持通过本接口修改 TPM 预付费保障包的 quota（TpmInputLimit/TpmOutputLimit/TimeSpan），这些值仅可在创建推理服务时指定。
- 当 RetryTPMPurchase 为 true 时，系统会异步重试 TPM 包购买，调用后需轮询推理服务状态确认结果。</p>
 * @method Models\ModifyGlossaryEntriesResponse ModifyGlossaryEntries(Models\ModifyGlossaryEntriesRequest $req) 批量修改术语条目。

在指定术语库下批量修改术语条目。单次最多修改 200 条。
 * @method Models\ModifyTokenPlanApiKeyResponse ModifyTokenPlanApiKey(Models\ModifyTokenPlanApiKeyRequest $req) 修改 TokenPlan APIKey 配置（网关关注字段）。

修改后自动通知网关更新缓存并同步额度中心。
 * @method Models\ModifyTokenPlanApiKeySecretResponse ModifyTokenPlanApiKeySecret(Models\ModifyTokenPlanApiKeySecretRequest $req) 重置 TokenPlan APIKey 密钥。

重新生成密钥值，密钥版本号递增，旧密钥立即失效。APIKey ID 不变。重置后需通过 DescribeTokenPlanApiKeySecret 查询新密钥。
 * @method Models\RenewTokenPlanTeamOrderResponse RenewTokenPlanTeamOrder(Models\RenewTokenPlanTeamOrderRequest $req) 续费套餐。

对已有的 TokenPlan 套餐发起续费下单并完成支付，成功后返回大订单 ID 及关联的子订单、资源信息。
 * @method Models\UpgradeTokenPlanTeamOrderResponse UpgradeTokenPlanTeamOrder(Models\UpgradeTokenPlanTeamOrderRequest $req) 升配套餐。

对已有的 TokenPlan 套餐发起升配下单并完成支付，扩容积分或 Token 额度，成功后返回大订单 ID 及关联的子订单、资源信息。新额度必须大于当前额度。
 */

class TokenhubClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "tokenhub.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "tokenhub";

    /**
     * @var string
     */
    protected $version = "2026-03-22";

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
        $respClass = "TencentCloud"."\\".ucfirst("tokenhub")."\\"."V20260322\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
