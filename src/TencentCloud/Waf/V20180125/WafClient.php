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

namespace TencentCloud\Waf\V20180125;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Waf\V20180125\Models as Models;

/**
 * @method Models\AddAntiFakeUrlResponse AddAntiFakeUrl(Models\AddAntiFakeUrlRequest $req) 添加防篡改url
 * @method Models\AddAntiInfoLeakRulesResponse AddAntiInfoLeakRules(Models\AddAntiInfoLeakRulesRequest $req) 添加信息防泄漏规则
 * @method Models\AddAreaBanAreasResponse AddAreaBanAreas(Models\AddAreaBanAreasRequest $req) 添加地域封禁中的地域信息
 * @method Models\AddAttackWhiteRuleResponse AddAttackWhiteRule(Models\AddAttackWhiteRuleRequest $req) 供用户控制台调用，增加Tiga规则引擎白名单。
 * @method Models\AddBatchCustomRuleResponse AddBatchCustomRule(Models\AddBatchCustomRuleRequest $req) 批量新增自定义规则接口
 * @method Models\AddBatchCustomWhiteRuleResponse AddBatchCustomWhiteRule(Models\AddBatchCustomWhiteRuleRequest $req) 增加批量精准白名单规则
 * @method Models\AddBlockPageResponse AddBlockPage(Models\AddBlockPageRequest $req) 添加自定义拦截页面，每个用户最多允许添加5个自定义拦截页面，添加完后需要审核通过才可以应用到域名。
 * @method Models\AddBypassAllRuleResponse AddBypassAllRule(Models\AddBypassAllRuleRequest $req) 添加一键bypass能力支持,直接添加APPID
 * @method Models\AddCustomRuleResponse AddCustomRule(Models\AddCustomRuleRequest $req) 增加访问控制（自定义策略）
 * @method Models\AddCustomWhiteRuleResponse AddCustomWhiteRule(Models\AddCustomWhiteRuleRequest $req) 增加精准白名单规则
 * @method Models\AddDomainWhiteRuleResponse AddDomainWhiteRule(Models\AddDomainWhiteRuleRequest $req) 增加域名规则白名单
 * @method Models\AddLLMSdkAccessResponse AddLLMSdkAccess(Models\AddLLMSdkAccessRequest $req) llmwaf-sdk新增接入配置接口
 * @method Models\AddResponsePageResponse AddResponsePage(Models\AddResponsePageRequest $req) 添加自定义响应页面，每个用户最多允许添加5个自定义响应页面，添加完后需要审核通过才可以应用到域名。
 * @method Models\AddSpartaProtectionResponse AddSpartaProtection(Models\AddSpartaProtectionRequest $req) 添加SaaS型WAF防护域名
 * @method Models\BatchOperateUserSignatureRulesResponse BatchOperateUserSignatureRules(Models\BatchOperateUserSignatureRulesRequest $req) 批量操作tiga子规则
 * @method Models\CreateAccessExportResponse CreateAccessExport(Models\CreateAccessExportRequest $req) 本接口用于创建访问日志导出
 * @method Models\CreateAndUpdateBatchCCRuleResponse CreateAndUpdateBatchCCRule(Models\CreateAndUpdateBatchCCRuleRequest $req) 批量cc规则配置接口
 * @method Models\CreateAreaBanRuleResponse CreateAreaBanRule(Models\CreateAreaBanRuleRequest $req) 添加（编辑）地域封禁中的地域信息
 * @method Models\CreateBatchIpAccessControlResponse CreateBatchIpAccessControl(Models\CreateBatchIpAccessControlRequest $req) 批量IP黑白名单新增接口
 * @method Models\CreateDealsResponse CreateDeals(Models\CreateDealsRequest $req) 计费资源购买、续费下单接口
 * @method Models\CreateExportResponse CreateExport(Models\CreateExportRequest $req) 本接口仅创建下载任务，任务返回的下载地址，请用户调用DescribeExports查看任务列表。其中有下载地址CosPath参数。参考文档https://cloud.tencent.com/document/product/614/56449
 * @method Models\CreateHostResponse CreateHost(Models\CreateHostRequest $req) clb-waf中添加防护域名
 * @method Models\CreateIpAccessControlResponse CreateIpAccessControl(Models\CreateIpAccessControlRequest $req) Waf IP黑白名单新增接口
 * @method Models\CreateOwaspWhiteRuleResponse CreateOwaspWhiteRule(Models\CreateOwaspWhiteRuleRequest $req) 添加规则引擎白名单
 * @method Models\CreatePostCKafkaFlowResponse CreatePostCKafkaFlow(Models\CreatePostCKafkaFlowRequest $req) 创建CKafka投递流任务
 * @method Models\CreatePostCLSFlowResponse CreatePostCLSFlow(Models\CreatePostCLSFlowRequest $req) 创建CLS投递流任务
 * @method Models\CreateProtectGroupResponse CreateProtectGroup(Models\CreateProtectGroupRequest $req) 新建防护对象组
 * @method Models\CreateRateLimitV2Response CreateRateLimitV2(Models\CreateRateLimitV2Request $req) 创建限流规则
 * @method Models\DeleteAccessExportResponse DeleteAccessExport(Models\DeleteAccessExportRequest $req) 本接口用于删除访问日志导出
 * @method Models\DeleteAntiFakeUrlResponse DeleteAntiFakeUrl(Models\DeleteAntiFakeUrlRequest $req) 删除防篡改url
 * @method Models\DeleteAntiInfoLeakRuleResponse DeleteAntiInfoLeakRule(Models\DeleteAntiInfoLeakRuleRequest $req) 信息防泄漏删除规则
 * @method Models\DeleteAttackDownloadRecordResponse DeleteAttackDownloadRecord(Models\DeleteAttackDownloadRecordRequest $req) 删除攻击日志下载任务记录
 * @method Models\DeleteAttackWhiteRuleResponse DeleteAttackWhiteRule(Models\DeleteAttackWhiteRuleRequest $req) 供用户控制台调用，删除Tiga规则引擎白名单。
 * @method Models\DeleteBatchCustomRuleResponse DeleteBatchCustomRule(Models\DeleteBatchCustomRuleRequest $req) [自定义规则]-批量删除接口
 * @method Models\DeleteBatchCustomWhiteRuleResponse DeleteBatchCustomWhiteRule(Models\DeleteBatchCustomWhiteRuleRequest $req) 删除批量精准白名单规则
 * @method Models\DeleteBatchIpAccessControlResponse DeleteBatchIpAccessControl(Models\DeleteBatchIpAccessControlRequest $req) 批量黑白名单删除接口
 * @method Models\DeleteBlockPageResponse DeleteBlockPage(Models\DeleteBlockPageRequest $req) 删除自定义拦截页面，所有应用了该拦截页面的域名都会自动删除该拦截页面。
 * @method Models\DeleteBotSceneUCBRuleResponse DeleteBotSceneUCBRule(Models\DeleteBotSceneUCBRuleRequest $req) 场景化后删除Bot的UCB自定义规则
 * @method Models\DeleteCCRuleResponse DeleteCCRule(Models\DeleteCCRuleRequest $req) Waf  CC V2 Delete接口
 * @method Models\DeleteCustomRuleResponse DeleteCustomRule(Models\DeleteCustomRuleRequest $req) 删除自定义规则
 * @method Models\DeleteCustomWhiteRuleResponse DeleteCustomWhiteRule(Models\DeleteCustomWhiteRuleRequest $req) 删除精准白名单规则
 * @method Models\DeleteDomainWhiteRulesResponse DeleteDomainWhiteRules(Models\DeleteDomainWhiteRulesRequest $req) 删除域名规则白名单
 * @method Models\DeleteExportResponse DeleteExport(Models\DeleteExportRequest $req) 本接口用于删除日志下载任务
 * @method Models\DeleteHostResponse DeleteHost(Models\DeleteHostRequest $req) 删除负载均衡型域名，支持批量操作。
 * @method Models\DeleteIpAccessControlResponse DeleteIpAccessControl(Models\DeleteIpAccessControlRequest $req) Waf IP黑白名单Delete接口（建议使用DeleteIpAccessControlV2来替换当前接口）
 * @method Models\DeleteIpAccessControlV2Response DeleteIpAccessControlV2(Models\DeleteIpAccessControlV2Request $req) Waf IP黑白名单最新版本删除接口
 * @method Models\DeleteLLMContentRuleResponse DeleteLLMContentRule(Models\DeleteLLMContentRuleRequest $req) 删除大模型内容防护规则
 * @method Models\DeleteLLMKeywordLibraryResponse DeleteLLMKeywordLibrary(Models\DeleteLLMKeywordLibraryRequest $req) 删除词库列表
 * @method Models\DeleteLLMSdkAccessResponse DeleteLLMSdkAccess(Models\DeleteLLMSdkAccessRequest $req) llmwaf-sdk删除接入配置接口
 * @method Models\DeleteOwaspRuleStatusResponse DeleteOwaspRuleStatus(Models\DeleteOwaspRuleStatusRequest $req) 解除门神规则的状态锁
 * @method Models\DeleteOwaspWhiteRuleResponse DeleteOwaspWhiteRule(Models\DeleteOwaspWhiteRuleRequest $req) 删除用户规则引擎白名单
 * @method Models\DeleteProtectGroupResponse DeleteProtectGroup(Models\DeleteProtectGroupRequest $req) 删除防护对象组
 * @method Models\DeleteProtectGroupDomainResponse DeleteProtectGroupDomain(Models\DeleteProtectGroupDomainRequest $req) 解除防护对象组中的域名绑定
 * @method Models\DeleteRateLimitsV2Response DeleteRateLimitsV2(Models\DeleteRateLimitsV2Request $req) 删除自研版限流规则
 * @method Models\DeleteResponsePageResponse DeleteResponsePage(Models\DeleteResponsePageRequest $req) 删除自定义响应页面，所有应用了该响应页面的域名都会自动删除该响应页面。
 * @method Models\DeleteSessionResponse DeleteSession(Models\DeleteSessionRequest $req) 删除CC攻击的session设置
 * @method Models\DeleteSpartaProtectionResponse DeleteSpartaProtection(Models\DeleteSpartaProtectionRequest $req) SaaS型WAF删除防护域名
 * @method Models\DescribeAccessExportsResponse DescribeAccessExports(Models\DescribeAccessExportsRequest $req) 本接口用于获取访问日志导出列表
 * @method Models\DescribeAccessFastAnalysisResponse DescribeAccessFastAnalysis(Models\DescribeAccessFastAnalysisRequest $req) 本接口用于访问日志的快速分析
 * @method Models\DescribeAccessHistogramResponse DescribeAccessHistogram(Models\DescribeAccessHistogramRequest $req) 本接口用于访问日志柱状趋势图
 * @method Models\DescribeAccessIndexResponse DescribeAccessIndex(Models\DescribeAccessIndexRequest $req) 本接口用于获取访问日志索引配置信息
 * @method Models\DescribeAfterPayInstancesResponse DescribeAfterPayInstances(Models\DescribeAfterPayInstancesRequest $req) 查询后付费实例列表。响应结构与 DescribeInstances 保持一致，全量返回实例字段（含各类套餐包信息），并额外填充 LLMTokenUsage（当天 token 消耗量与近 7 天趋势）。

针对按量后付费基础安全实例（Edition 为 sparta-waf / clb-waf），额外返回实例维度的实时统计，用于控制台「实例管理」页展示：
1. DomainCount：实时去重后的接入域名数（含云原生防护对象默认虚拟域名）；
2. ExpertRuleCount：实时开启的专家规则数，口径为接入域名数 × 1；
3. CustomRuleCount：该实例下所有接入域名的实时自定义规则条数之和。

注意事项：
- 上述 3 个字段均为调用时刻的实时快照，非按小时的计费计量值；
- 与账单接口 DescribeWafPostpaidBillDetail 返回的小时计量值（DomainUsage / ExpertUsage / CustomUsage）可能存在差异：账单侧按自然小时计量、包含小时内已删除的规则，且自定义规则在多实例共用同一域名时会平分并向上取整，而本接口不做平分、不含已删除规则；
- Edition 为 llm-sdk-waf 等非基础安全实例无域名接入与规则概念，上述 3 个字段固定为 0。
 * @method Models\DescribeAntiFakeRulesResponse DescribeAntiFakeRules(Models\DescribeAntiFakeRulesRequest $req) 获取防篡改url
 * @method Models\DescribeAntiInfoLeakageRulesResponse DescribeAntiInfoLeakageRules(Models\DescribeAntiInfoLeakageRulesRequest $req) 取得信息防泄漏规则列表
 * @method Models\DescribeApiAggregateTopNResponse DescribeApiAggregateTopN(Models\DescribeApiAggregateTopNRequest $req) 获取Api安全模块的访问日志聚合topN
 * @method Models\DescribeApiDetailResponse DescribeApiDetail(Models\DescribeApiDetailRequest $req) 获取Api请求详情信息
 * @method Models\DescribeApiListVersionTwoResponse DescribeApiListVersionTwo(Models\DescribeApiListVersionTwoRequest $req) api资产列表
 * @method Models\DescribeApiSecEventDetailResponse DescribeApiSecEventDetail(Models\DescribeApiSecEventDetailRequest $req) API安全事件详情查询接口
 * @method Models\DescribeApiSecEventListResponse DescribeApiSecEventList(Models\DescribeApiSecEventListRequest $req) api安全事件列表
 * @method Models\DescribeApiSecSensitiveRuleListResponse DescribeApiSecSensitiveRuleList(Models\DescribeApiSecSensitiveRuleListRequest $req) 获取api安全敏感规则列表
 * @method Models\DescribeAreaBanAreasResponse DescribeAreaBanAreas(Models\DescribeAreaBanAreasRequest $req) 获取地域封禁配置包括地域封禁开关，设置封禁的地区信息
 * @method Models\DescribeAreaBanRuleResponse DescribeAreaBanRule(Models\DescribeAreaBanRuleRequest $req) 获取地域封禁规则配置
 * @method Models\DescribeAreaBanSupportAreasResponse DescribeAreaBanSupportAreas(Models\DescribeAreaBanSupportAreasRequest $req) 获取WAF地域封禁支持的地域列表
 * @method Models\DescribeAttackOverviewResponse DescribeAttackOverview(Models\DescribeAttackOverviewRequest $req) 攻击总览
 * @method Models\DescribeAttackTypeResponse DescribeAttackType(Models\DescribeAttackTypeRequest $req) 查询指定域名TOP N攻击类型
 * @method Models\DescribeAttackWhiteRuleResponse DescribeAttackWhiteRule(Models\DescribeAttackWhiteRuleRequest $req) 获取用户规则白名单列表
 * @method Models\DescribeAutoDenyIPResponse DescribeAutoDenyIP(Models\DescribeAutoDenyIPRequest $req) 描述WAF自动封禁IP详情,对齐自动封堵状态
 * @method Models\DescribeBatchCustomRuleListResponse DescribeBatchCustomRuleList(Models\DescribeBatchCustomRuleListRequest $req) 批量自定义规则列表接口
 * @method Models\DescribeBatchCustomWhiteRulesResponse DescribeBatchCustomWhiteRules(Models\DescribeBatchCustomWhiteRulesRequest $req) 获取批量精准白名单的规则列表
 * @method Models\DescribeBatchIpAccessControlResponse DescribeBatchIpAccessControl(Models\DescribeBatchIpAccessControlRequest $req) Waf 批量防护IP黑白名单查询
 * @method Models\DescribeBotIdRuleResponse DescribeBotIdRule(Models\DescribeBotIdRuleRequest $req) 获取BotId规则列表1
 * @method Models\DescribeBotSceneListResponse DescribeBotSceneList(Models\DescribeBotSceneListRequest $req) 获取BOT场景列表与概览
 * @method Models\DescribeBotSceneOverviewResponse DescribeBotSceneOverview(Models\DescribeBotSceneOverviewRequest $req) 获取Bot场景全局概览
 * @method Models\DescribeBotSceneUCBRuleResponse DescribeBotSceneUCBRule(Models\DescribeBotSceneUCBRuleRequest $req) 场景化后Bot获取UCB自定义规则策略
 * @method Models\DescribeCCAutoStatusResponse DescribeCCAutoStatus(Models\DescribeCCAutoStatusRequest $req) 获取SAAS型接入的紧急CC防护状态
 * @method Models\DescribeCCRuleResponse DescribeCCRule(Models\DescribeCCRuleRequest $req) Waf  CC V2 Query接口
 * @method Models\DescribeCCRuleListResponse DescribeCCRuleList(Models\DescribeCCRuleListRequest $req) 根据多条件查询CC规则
 * @method Models\DescribeCertificateVerifyResultResponse DescribeCertificateVerifyResult(Models\DescribeCertificateVerifyResultRequest $req) 获取证书的检查结果
 * @method Models\DescribeCiphersDetailResponse DescribeCiphersDetail(Models\DescribeCiphersDetailRequest $req) Saas型WAF接入查询加密套件信息
 * @method Models\DescribeCustomPageResponse DescribeCustomPage(Models\DescribeCustomPageRequest $req) 展示自定义页面
 * @method Models\DescribeCustomPageRuleResponse DescribeCustomPageRule(Models\DescribeCustomPageRuleRequest $req) 展示自定义页面的引用规则
 * @method Models\DescribeCustomRuleListResponse DescribeCustomRuleList(Models\DescribeCustomRuleListRequest $req) 获取防护配置中的访问控制策略列表
 * @method Models\DescribeCustomWhiteRuleResponse DescribeCustomWhiteRule(Models\DescribeCustomWhiteRuleRequest $req) 获取防护配置中的精准白名单策略列表
 * @method Models\DescribeDomainCountInfoResponse DescribeDomainCountInfo(Models\DescribeDomainCountInfoRequest $req) 获取域名概况
 * @method Models\DescribeDomainDetailsClbResponse DescribeDomainDetailsClb(Models\DescribeDomainDetailsClbRequest $req) 获取一个clbwaf域名详情
 * @method Models\DescribeDomainDetailsSaasResponse DescribeDomainDetailsSaas(Models\DescribeDomainDetailsSaasRequest $req) 查询单个saaswaf域名详情
 * @method Models\DescribeDomainRulesResponse DescribeDomainRules(Models\DescribeDomainRulesRequest $req) 拉取域名的防护规则列表
 * @method Models\DescribeDomainVerifyResultResponse DescribeDomainVerifyResult(Models\DescribeDomainVerifyResultRequest $req) 获取添加域名操作的结果
 * @method Models\DescribeDomainWhiteRulesResponse DescribeDomainWhiteRules(Models\DescribeDomainWhiteRulesRequest $req) 获取域名的规则白名单
 * @method Models\DescribeDomainsResponse DescribeDomains(Models\DescribeDomainsRequest $req) 查询用户所有域名的详细信息
 * @method Models\DescribeExportsResponse DescribeExports(Models\DescribeExportsRequest $req) 本接口用于获取日志下载任务列表
 * @method Models\DescribeFindDomainListResponse DescribeFindDomainList(Models\DescribeFindDomainListRequest $req) 获取发现域名列表接口
 * @method Models\DescribeFlowTrendResponse DescribeFlowTrend(Models\DescribeFlowTrendRequest $req) 获取waf流量访问趋势
 * @method Models\DescribeHistogramResponse DescribeHistogram(Models\DescribeHistogramRequest $req) 查询多种条件的聚类分析
 * @method Models\DescribeHostResponse DescribeHost(Models\DescribeHostRequest $req) clb-waf获取防护域名详情
 * @method Models\DescribeHostLimitResponse DescribeHostLimit(Models\DescribeHostLimitRequest $req) 添加域名的首先验证是否购买了套餐，是否没有达到购买套餐的限制，域名是否已经添加
 * @method Models\DescribeHostsResponse DescribeHosts(Models\DescribeHostsRequest $req) clb-waf中获取防护域名列表
 * @method Models\DescribeInstancesResponse DescribeInstances(Models\DescribeInstancesRequest $req) 查询用户所有实例的详细信息
 * @method Models\DescribeIpAccessControlResponse DescribeIpAccessControl(Models\DescribeIpAccessControlRequest $req) Waf ip黑白名单查询
 * @method Models\DescribeIpHitItemsResponse DescribeIpHitItems(Models\DescribeIpHitItemsRequest $req) Waf  IP封堵状态查询
 * @method Models\DescribeLLMContentRuleListResponse DescribeLLMContentRuleList(Models\DescribeLLMContentRuleListRequest $req) 获取LLM大模型内容防护规则
 * @method Models\DescribeLLMContentSecCheckResponse DescribeLLMContentSecCheck(Models\DescribeLLMContentSecCheckRequest $req) 大模型请求内容和响应内容审核接口
 * @method Models\DescribeLLMHourBillDetailResponse DescribeLLMHourBillDetail(Models\DescribeLLMHourBillDetailRequest $req) 查询单实例、单日的按小时账单明细，包含账单预估总额、分项费用、分时趋势和分时明细
 * @method Models\DescribeLLMKeywordLibraryResponse DescribeLLMKeywordLibrary(Models\DescribeLLMKeywordLibraryRequest $req) 查询关键词列表
 * @method Models\DescribeLLMSdkAccessResponse DescribeLLMSdkAccess(Models\DescribeLLMSdkAccessRequest $req) 查询sdk接入配置
 * @method Models\DescribeLLMWafDLPRulesResponse DescribeLLMWafDLPRules(Models\DescribeLLMWafDLPRulesRequest $req) 查询 DLP 规则
 * @method Models\DescribeLLMWafProtectRulesResponse DescribeLLMWafProtectRules(Models\DescribeLLMWafProtectRulesRequest $req) 查询 LLM 规则请求
 * @method Models\DescribeLLMWafToolCallRulesResponse DescribeLLMWafToolCallRules(Models\DescribeLLMWafToolCallRulesRequest $req) 查询 Tool Call 规则
 * @method Models\DescribeLogHistogramResponse DescribeLogHistogram(Models\DescribeLogHistogramRequest $req) 本接口用于构建日志数量直方图
 * @method Models\DescribeModuleStatusResponse DescribeModuleStatus(Models\DescribeModuleStatusRequest $req) 查询各个waf基础安全模块的开关状态，看每个模块是否开启
 * @method Models\DescribeObjectsResponse DescribeObjects(Models\DescribeObjectsRequest $req) 查看CLB/TSE防护对象列表
 * @method Models\DescribeOwaspRuleTypesResponse DescribeOwaspRuleTypes(Models\DescribeOwaspRuleTypesRequest $req) 查询规则引擎的规则类型列表
 * @method Models\DescribeOwaspRulesResponse DescribeOwaspRules(Models\DescribeOwaspRulesRequest $req) 查询规则引擎的规则列表
 * @method Models\DescribeOwaspWhiteRulesResponse DescribeOwaspWhiteRules(Models\DescribeOwaspWhiteRulesRequest $req) 获取规则引擎白名单列表
 * @method Models\DescribePeakPointsResponse DescribePeakPoints(Models\DescribePeakPointsRequest $req) 查询业务和攻击概要趋势
 * @method Models\DescribePeakValueResponse DescribePeakValue(Models\DescribePeakValueRequest $req) 获取业务和攻击概览峰值
 * @method Models\DescribePolicyStatusResponse DescribePolicyStatus(Models\DescribePolicyStatusRequest $req) 获取防护状态以及生效的实例id
 * @method Models\DescribePortsResponse DescribePorts(Models\DescribePortsRequest $req) 获取Saas型WAF防护端口列表
 * @method Models\DescribePostCKafkaFlowsResponse DescribePostCKafkaFlows(Models\DescribePostCKafkaFlowsRequest $req) 获取CKafka投递流任务列表
 * @method Models\DescribePostCLSFlowsResponse DescribePostCLSFlows(Models\DescribePostCLSFlowsRequest $req) 获取CLS投递流任务列表
 * @method Models\DescribeProtectGroupResponse DescribeProtectGroup(Models\DescribeProtectGroupRequest $req) 获取防护对象组详情
 * @method Models\DescribeProtectionModesResponse DescribeProtectionModes(Models\DescribeProtectionModesRequest $req) 查询Tiga引擎大类规则及其防护模式
 * @method Models\DescribeQClawContentSecCheckResponse DescribeQClawContentSecCheck(Models\DescribeQClawContentSecCheckRequest $req) 大模型请求内容和响应内容审核接口
 * @method Models\DescribeRateLimitsV2Response DescribeRateLimitsV2(Models\DescribeRateLimitsV2Request $req) 查询限流规则列表接口
 * @method Models\DescribeRuleLimitResponse DescribeRuleLimit(Models\DescribeRuleLimitRequest $req) 获取各个模块具体的规格限制
 * @method Models\DescribeScanIpResponse DescribeScanIp(Models\DescribeScanIpRequest $req) 查询扫描ip
 * @method Models\DescribeSessionResponse DescribeSession(Models\DescribeSessionRequest $req) Waf 会话定义查询接口
 * @method Models\DescribeSkillSecScanResultResponse DescribeSkillSecScanResult(Models\DescribeSkillSecScanResultRequest $req) 根据文件Hash查询Skill安全检测结果
 * @method Models\DescribeSpartaProtectionInfoResponse DescribeSpartaProtectionInfo(Models\DescribeSpartaProtectionInfoRequest $req) waf斯巴达-获取防护域名信息
 * @method Models\DescribeTlsVersionResponse DescribeTlsVersion(Models\DescribeTlsVersionRequest $req) 查询SaaS型WAF支持的TLS版本
 * @method Models\DescribeTopAttackDomainResponse DescribeTopAttackDomain(Models\DescribeTopAttackDomainRequest $req) 查询Top5的攻击域名
 * @method Models\DescribeTopicsResponse DescribeTopics(Models\DescribeTopicsRequest $req) 本接口用于获取日志主题列表，支持分页
 * @method Models\DescribeUserCdcClbWafRegionsResponse DescribeUserCdcClbWafRegions(Models\DescribeUserCdcClbWafRegionsRequest $req) 在CDC场景下，负载均衡型WAF的添加、编辑域名配置的时候，需要展示CDC负载均衡型WAF（cdc-clb-waf)支持的地域列表，通过DescribeUserCdcClbWafRegions既可以获得当前对客户已经开放的地域列表
 * @method Models\DescribeUserClbWafRegionsResponse DescribeUserClbWafRegions(Models\DescribeUserClbWafRegionsRequest $req) 在负载均衡型WAF的添加、编辑域名配置的时候，需要展示负载均衡型WAF（clb-waf)支持的地域列表，通过DescribeUserClbWafRegions既可以获得当前对客户已经开放的地域列表
 * @method Models\DescribeUserDomainInfoResponse DescribeUserDomainInfo(Models\DescribeUserDomainInfoRequest $req) 查询saas和clb的域名信息
 * @method Models\DescribeUserLevelResponse DescribeUserLevel(Models\DescribeUserLevelRequest $req) 获取用户防护规则等级
 * @method Models\DescribeUserSignatureClassResponse DescribeUserSignatureClass(Models\DescribeUserSignatureClassRequest $req) 查询Tiga引擎规则类型及状态
 * @method Models\DescribeUserSignatureRuleResponse DescribeUserSignatureRule(Models\DescribeUserSignatureRuleRequest $req) 获取用户特征规则列表
 * @method Models\DescribeUserSignatureRuleV2Response DescribeUserSignatureRuleV2(Models\DescribeUserSignatureRuleV2Request $req) 获取用户特征规则列表
 * @method Models\DescribeVipInfoResponse DescribeVipInfo(Models\DescribeVipInfoRequest $req) 根据过滤条件查询VIP信息
 * @method Models\DescribeWafAutoDenyRulesResponse DescribeWafAutoDenyRules(Models\DescribeWafAutoDenyRulesRequest $req) 返回ip惩罚规则详细信息
 * @method Models\DescribeWafAutoDenyStatusResponse DescribeWafAutoDenyStatus(Models\DescribeWafAutoDenyStatusRequest $req) 废弃接口

描述WAF自动封禁模块详情
 * @method Models\DescribeWafThreatenIntelligenceResponse DescribeWafThreatenIntelligence(Models\DescribeWafThreatenIntelligenceRequest $req) 描述WAF威胁情报封禁模块配置详情
 * @method Models\DescribeWebshellStatusResponse DescribeWebshellStatus(Models\DescribeWebshellStatusRequest $req) 获取域名的webshell状态
 * @method Models\DestroyPostCKafkaFlowResponse DestroyPostCKafkaFlow(Models\DestroyPostCKafkaFlowRequest $req) 销毁CKafka投递流任务
 * @method Models\DestroyPostCLSFlowResponse DestroyPostCLSFlow(Models\DestroyPostCLSFlowRequest $req) 销毁CLS投递流任务
 * @method Models\EnableClientMsgResponse EnableClientMsg(Models\EnableClientMsgRequest $req) 开关开启后，会将客户端的ip和port透传到后端
 * @method Models\EnableRateLimitsV2Response EnableRateLimitsV2(Models\EnableRateLimitsV2Request $req) 批量更改自研版限流规则开关
 * @method Models\ExportLLMKeywordLibResponse ExportLLMKeywordLib(Models\ExportLLMKeywordLibRequest $req) 导出词库文件
 * @method Models\FreshAntiFakeUrlResponse FreshAntiFakeUrl(Models\FreshAntiFakeUrlRequest $req) 刷新防篡改url
 * @method Models\GenerateDealsAndPayNewResponse GenerateDealsAndPayNew(Models\GenerateDealsAndPayNewRequest $req) 计费资源购买、续费下单接口
 * @method Models\GenerateLLMSecAnswerResponse GenerateLLMSecAnswer(Models\GenerateLLMSecAnswerRequest $req) 大模型安全代答生成接口。当用户输入命中内容安全风险检测规则时，调用本接口由大模型实时生成安全合规的替代回答。
 * @method Models\GetAttackDownloadRecordsResponse GetAttackDownloadRecords(Models\GetAttackDownloadRecordsRequest $req) 查询下载攻击日志任务记录列表
 * @method Models\GetAttackHistogramResponse GetAttackHistogram(Models\GetAttackHistogramRequest $req) 生成攻击日志的产生时间柱状图
 * @method Models\GetAttackTotalCountResponse GetAttackTotalCount(Models\GetAttackTotalCountRequest $req) 按照条件查询展示攻击总次数
 * @method Models\GetInstanceQpsLimitResponse GetInstanceQpsLimit(Models\GetInstanceQpsLimitRequest $req) 获取套餐实例的弹性qps上限
 * @method Models\GetOrganizationRoleResponse GetOrganizationRole(Models\GetOrganizationRoleRequest $req) 获取集团账号角色
 * @method Models\ImportIpAccessControlResponse ImportIpAccessControl(Models\ImportIpAccessControlRequest $req) 导入IP黑白名单
 * @method Models\ModifyAntiFakeUrlResponse ModifyAntiFakeUrl(Models\ModifyAntiFakeUrlRequest $req) 编辑防篡改url
 * @method Models\ModifyAntiFakeUrlStatusResponse ModifyAntiFakeUrlStatus(Models\ModifyAntiFakeUrlStatusRequest $req) 切换防篡改开关
 * @method Models\ModifyAntiInfoLeakRuleStatusResponse ModifyAntiInfoLeakRuleStatus(Models\ModifyAntiInfoLeakRuleStatusRequest $req) 信息防泄漏切换规则开关
 * @method Models\ModifyAntiInfoLeakRulesResponse ModifyAntiInfoLeakRules(Models\ModifyAntiInfoLeakRulesRequest $req) 编辑信息防泄漏规则
 * @method Models\ModifyApiAnalyzeStatusResponse ModifyApiAnalyzeStatus(Models\ModifyApiAnalyzeStatusRequest $req) api分析页面开关
 * @method Models\ModifyApiSecEventChangeResponse ModifyApiSecEventChange(Models\ModifyApiSecEventChangeRequest $req) api安全状态变更接口
 * @method Models\ModifyApiSecSensitiveRuleResponse ModifyApiSecSensitiveRule(Models\ModifyApiSecSensitiveRuleRequest $req) 修改api安全敏感检测规则
 * @method Models\ModifyAreaBanAreasResponse ModifyAreaBanAreas(Models\ModifyAreaBanAreasRequest $req) 修改地域封禁中的地域信息
 * @method Models\ModifyAreaBanRuleResponse ModifyAreaBanRule(Models\ModifyAreaBanRuleRequest $req) 添加（编辑）地域封禁中的地域信息
 * @method Models\ModifyAreaBanStatusResponse ModifyAreaBanStatus(Models\ModifyAreaBanStatusRequest $req) 修改防护域名的地域封禁状态
 * @method Models\ModifyAttackWhiteRuleResponse ModifyAttackWhiteRule(Models\ModifyAttackWhiteRuleRequest $req) 供用户控制台调用，修改Tiga规则引擎白名单。
 * @method Models\ModifyBatchCustomRuleResponse ModifyBatchCustomRule(Models\ModifyBatchCustomRuleRequest $req) 批量编辑自定义规则接口
 * @method Models\ModifyBatchCustomRuleStatusResponse ModifyBatchCustomRuleStatus(Models\ModifyBatchCustomRuleStatusRequest $req) 批量自定义规则开关接口
 * @method Models\ModifyBatchCustomWhiteRuleResponse ModifyBatchCustomWhiteRule(Models\ModifyBatchCustomWhiteRuleRequest $req) 修改批量精准白名单规则
 * @method Models\ModifyBatchCustomWhiteRuleStatusResponse ModifyBatchCustomWhiteRuleStatus(Models\ModifyBatchCustomWhiteRuleStatusRequest $req) 更新批量精准白名单规则
 * @method Models\ModifyBatchIpAccessControlResponse ModifyBatchIpAccessControl(Models\ModifyBatchIpAccessControlRequest $req) 批量IP黑白名单新增接口
 * @method Models\ModifyBotIdRuleResponse ModifyBotIdRule(Models\ModifyBotIdRuleRequest $req) 修改Bot-ID规则配置1
 * @method Models\ModifyBotSceneStatusResponse ModifyBotSceneStatus(Models\ModifyBotSceneStatusRequest $req) bot子场景开关
 * @method Models\ModifyBotSceneUCBRuleResponse ModifyBotSceneUCBRule(Models\ModifyBotSceneUCBRuleRequest $req) 【接口复用】场景化后更新Bot的UCB自定义规则，两个调用位置：1.BOT全局白名单 2.BOT场景配置
 * @method Models\ModifyBotStatusResponse ModifyBotStatus(Models\ModifyBotStatusRequest $req) Bot_V2 bot总开关更新
 * @method Models\ModifyCustomRuleResponse ModifyCustomRule(Models\ModifyCustomRuleRequest $req) 编辑自定义规则
 * @method Models\ModifyCustomRuleStatusResponse ModifyCustomRuleStatus(Models\ModifyCustomRuleStatusRequest $req) 开启或禁用访问控制（自定义策略）
 * @method Models\ModifyCustomWhiteRuleResponse ModifyCustomWhiteRule(Models\ModifyCustomWhiteRuleRequest $req) 编辑精准白名单
 * @method Models\ModifyCustomWhiteRuleStatusResponse ModifyCustomWhiteRuleStatus(Models\ModifyCustomWhiteRuleStatusRequest $req) 开启或禁用精准白名单
 * @method Models\ModifyDomainIpv6StatusResponse ModifyDomainIpv6Status(Models\ModifyDomainIpv6StatusRequest $req) 切换ipv6开关
 * @method Models\ModifyDomainPostActionResponse ModifyDomainPostAction(Models\ModifyDomainPostActionRequest $req) 修改域名投递状态
 * @method Models\ModifyDomainWhiteRuleResponse ModifyDomainWhiteRule(Models\ModifyDomainWhiteRuleRequest $req) 修改域名规则白名单
 * @method Models\ModifyDomainsCLSStatusResponse ModifyDomainsCLSStatus(Models\ModifyDomainsCLSStatusRequest $req) 修改域名列表的访问日志开关
 * @method Models\ModifyGenerateDealsResponse ModifyGenerateDeals(Models\ModifyGenerateDealsRequest $req) 提供给clb等使用的waf实例下单接口，目前只支持clb旗舰版实例的下单，该接口会进行入参校验，然后调用是否为收购用户，然后调用计费接口下单。目前只支持预付费下单
 * @method Models\ModifyHostResponse ModifyHost(Models\ModifyHostRequest $req) 编辑负载均衡型WAF防护域名配置
 * @method Models\ModifyHostFlowModeResponse ModifyHostFlowMode(Models\ModifyHostFlowModeRequest $req) 设置负载均衡型WAF防护域名的流量模式，切换镜像模式和清洗模式
 * @method Models\ModifyHostModeResponse ModifyHostMode(Models\ModifyHostModeRequest $req) clb-waf设置防护域名防护状态
 * @method Models\ModifyHostStatusResponse ModifyHostStatus(Models\ModifyHostStatusRequest $req) clb-waf 设置防护域名WAF开关
支持批量操作。
 * @method Models\ModifyInstanceAttackLogPostResponse ModifyInstanceAttackLogPost(Models\ModifyInstanceAttackLogPostRequest $req) 修改实例攻击日志投递开关，企业版及以上版本可以开通，否则返回错误
 * @method Models\ModifyInstanceElasticModeResponse ModifyInstanceElasticMode(Models\ModifyInstanceElasticModeRequest $req) 接口无用，没有人调用

修改实例的QPS弹性计费开关
 * @method Models\ModifyInstanceNameResponse ModifyInstanceName(Models\ModifyInstanceNameRequest $req) 修改实例的名称
 * @method Models\ModifyInstanceQpsLimitResponse ModifyInstanceQpsLimit(Models\ModifyInstanceQpsLimitRequest $req) 设置套餐实例的弹性qps上限
 * @method Models\ModifyInstanceRenewFlagResponse ModifyInstanceRenewFlag(Models\ModifyInstanceRenewFlagRequest $req) 修改实例的自动续费开关
 * @method Models\ModifyIpAccessControlResponse ModifyIpAccessControl(Models\ModifyIpAccessControlRequest $req) Waf IP黑白名单编辑接口
 * @method Models\ModifyLLMContentRuleResponse ModifyLLMContentRule(Models\ModifyLLMContentRuleRequest $req) 更新大模型内容安全规则
 * @method Models\ModifyLLMContentRuleStatusResponse ModifyLLMContentRuleStatus(Models\ModifyLLMContentRuleStatusRequest $req) 切换大模型内容防护规则开关
 * @method Models\ModifyLLMKeywordLibraryResponse ModifyLLMKeywordLibrary(Models\ModifyLLMKeywordLibraryRequest $req) 用户修改自定义词库
 * @method Models\ModifyLLMSdkAccessResponse ModifyLLMSdkAccess(Models\ModifyLLMSdkAccessRequest $req) llmwaf-sdk边界接入配置接口
 * @method Models\ModifyLLMStatusResponse ModifyLLMStatus(Models\ModifyLLMStatusRequest $req) 修改大模型防护的模块开关状态，支持总开关及各子模块独立开关的开启/关闭操作。开启前需确保实例已购买大模型防护能力，未购买时开启操作会返回 AuthFailure.ErrCodeNoPurchased 错误。
 * @method Models\ModifyLLMWafDLPRuleResponse ModifyLLMWafDLPRule(Models\ModifyLLMWafDLPRuleRequest $req) 修改llmwaf DLP 规则
 * @method Models\ModifyLLMWafProtectRuleResponse ModifyLLMWafProtectRule(Models\ModifyLLMWafProtectRuleRequest $req) 修改 LLM 规则
 * @method Models\ModifyLLMWafToolCallRuleResponse ModifyLLMWafToolCallRule(Models\ModifyLLMWafToolCallRuleRequest $req) 修改 Tool Call 规则
 * @method Models\ModifyModuleStatusResponse ModifyModuleStatus(Models\ModifyModuleStatusRequest $req) 设置某个domain下基础安全模块的开关
 * @method Models\ModifyObjectResponse ModifyObject(Models\ModifyObjectRequest $req) 修改防护对象
 * @method Models\ModifyObjectsResponse ModifyObjects(Models\ModifyObjectsRequest $req) 批量修改防护对象
 * @method Models\ModifyOwaspDomainUpdateStatusResponse ModifyOwaspDomainUpdateStatus(Models\ModifyOwaspDomainUpdateStatusRequest $req) 修改域名新规则状态
 * @method Models\ModifyOwaspRuleStatusResponse ModifyOwaspRuleStatus(Models\ModifyOwaspRuleStatusRequest $req) 更新规则的开关
 * @method Models\ModifyOwaspRuleTypeActionResponse ModifyOwaspRuleTypeAction(Models\ModifyOwaspRuleTypeActionRequest $req) 更新规则类型的防护模式
 * @method Models\ModifyOwaspRuleTypeLevelResponse ModifyOwaspRuleTypeLevel(Models\ModifyOwaspRuleTypeLevelRequest $req) 更新规则类型的防护等级
 * @method Models\ModifyOwaspRuleTypeStatusResponse ModifyOwaspRuleTypeStatus(Models\ModifyOwaspRuleTypeStatusRequest $req) 更新规则类型的开关
 * @method Models\ModifyOwaspWhiteRuleResponse ModifyOwaspWhiteRule(Models\ModifyOwaspWhiteRuleRequest $req) 编辑规则引擎白名单
 * @method Models\ModifyProtectGroupResponse ModifyProtectGroup(Models\ModifyProtectGroupRequest $req) 编辑防护对象组
 * @method Models\ModifyProtectionLevelResponse ModifyProtectionLevel(Models\ModifyProtectionLevelRequest $req) 更改防护等级
 * @method Models\ModifyProtectionStatusResponse ModifyProtectionStatus(Models\ModifyProtectionStatusRequest $req) 开启、关闭WAF开关
 * @method Models\ModifySpartaProtectionResponse ModifySpartaProtection(Models\ModifySpartaProtectionRequest $req) 编辑SaaS型WAF域名配置
 * @method Models\ModifySpartaProtectionModeResponse ModifySpartaProtectionMode(Models\ModifySpartaProtectionModeRequest $req) 设置waf防护状态
 * @method Models\ModifyUserLevelResponse ModifyUserLevel(Models\ModifyUserLevelRequest $req) 修改用户防护规则等级
 * @method Models\ModifyUserSignatureClassResponse ModifyUserSignatureClass(Models\ModifyUserSignatureClassRequest $req) 切换Tiga引擎规则类型的生效开关
 * @method Models\ModifyUserSignatureRuleResponse ModifyUserSignatureRule(Models\ModifyUserSignatureRuleRequest $req) 修改用户防护规则，开启关闭具体的某条规则
 * @method Models\ModifyUserSignatureRuleV2Response ModifyUserSignatureRuleV2(Models\ModifyUserSignatureRuleV2Request $req) 修改用户防护规则，开启关闭具体的某条规则
 * @method Models\ModifyWafAutoDenyRulesResponse ModifyWafAutoDenyRules(Models\ModifyWafAutoDenyRulesRequest $req) 修改ip惩罚规则
 * @method Models\ModifyWafThreatenIntelligenceResponse ModifyWafThreatenIntelligence(Models\ModifyWafThreatenIntelligenceRequest $req) 配置WAF威胁情报封禁模块详情
 * @method Models\ModifyWebshellStatusResponse ModifyWebshellStatus(Models\ModifyWebshellStatusRequest $req) 设置域名的webshell状态。
 * @method Models\PostAttackDownloadTaskResponse PostAttackDownloadTask(Models\PostAttackDownloadTaskRequest $req) 创建搜索下载攻击日志任务，使用CLS新版本的搜索下载getlog接口
 * @method Models\QueryBypassAllStatusResponse QueryBypassAllStatus(Models\QueryBypassAllStatusRequest $req) 查询该用户是否被加入了全局的bypass列表
 * @method Models\QueryClientMsgResponse QueryClientMsg(Models\QueryClientMsgRequest $req) 查询是否开启透传客户端信息
 * @method Models\RefreshAccessCheckResultResponse RefreshAccessCheckResult(Models\RefreshAccessCheckResultRequest $req) 刷新接入检查的结果，后台会生成接入检查任务
 * @method Models\RemoveBypassAllRuleResponse RemoveBypassAllRule(Models\RemoveBypassAllRuleRequest $req) 删除一键bypass规则
 * @method Models\SearchAccessLogResponse SearchAccessLog(Models\SearchAccessLogRequest $req) 本接口用于搜索WAF访问日志
 * @method Models\SearchAttackLogResponse SearchAttackLog(Models\SearchAttackLogRequest $req) 新版本CLS接口存在参数变化，query改成了query_string支持lucence语法接口搜索查询。
 * @method Models\SearchLogResponse SearchLog(Models\SearchLogRequest $req) 本接口用于检索分析日志，使用该接口时请注意如下事项：
1. 该接口除受默认接口请求频率限制外，针对单个日志主题，查询并发数不能超过15。
2. 检索语法建议使用CQL语法规则，请使用SyntaxRule参数，将值设置为1。
3. API返回数据包最大49MB，建议启用 gzip 压缩（HTTP Request Header Accept-Encoding:gzip）。
 * @method Models\SwitchDomainRulesResponse SwitchDomainRules(Models\SwitchDomainRulesRequest $req) 切换域名的规则开关
 * @method Models\SwitchElasticModeResponse SwitchElasticMode(Models\SwitchElasticModeRequest $req) 切换弹性的开关
 * @method Models\UpdateProtectionModesResponse UpdateProtectionModes(Models\UpdateProtectionModesRequest $req) 更新Tiga引擎下大类规则的防护模式
 * @method Models\UpdateRateLimitV2Response UpdateRateLimitV2(Models\UpdateRateLimitV2Request $req) 更新自研版限流规则
 * @method Models\UploadSkillSecScanResponse UploadSkillSecScan(Models\UploadSkillSecScanRequest $req) 上传Skill ZIP文件，触发异步安全检测
 * @method Models\UpsertCCAutoStatusResponse UpsertCCAutoStatus(Models\UpsertCCAutoStatusRequest $req) 编辑SAAS型接入的紧急CC防护状态
 * @method Models\UpsertCCRuleResponse UpsertCCRule(Models\UpsertCCRuleRequest $req) Waf  CC V2 Upsert接口
 * @method Models\UpsertIpAccessControlResponse UpsertIpAccessControl(Models\UpsertIpAccessControlRequest $req) Waf IP黑白名单Upsert接口（建议使用CreateIpAccessControl、ModifyIpAccessControl来替换当前接口）
 * @method Models\UpsertSessionResponse UpsertSession(Models\UpsertSessionRequest $req) 新增或更新WAF会话（Session）定义
说明：SessionID传-1时为新增，传已有ID时为更新。每个域名最多支持10条会话规则。
 */

class WafClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "waf.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "waf";

    /**
     * @var string
     */
    protected $version = "2018-01-25";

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
        $respClass = "TencentCloud"."\\".ucfirst("waf")."\\"."V20180125\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
