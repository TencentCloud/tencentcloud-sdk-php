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

namespace TencentCloud\Tione\V20211111;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Tione\V20211111\Models as Models;

/**
 * @method Models\ChatCompletionResponse ChatCompletion(Models\ChatCompletionRequest $req) 该接口支持与自行部署的大模型的聊天。

使用该接口调用时需要携带腾讯云的密钥信息用于身份信息鉴权，建议通过腾讯云的云 API SDK调用，具体可以参考
https://cloud.tencent.com/document/product/1278/85305
 * @method Models\CreateAggregatedMetricConfigResponse CreateAggregatedMetricConfig(Models\CreateAggregatedMetricConfigRequest $req) 创建聚合指标配置
 * @method Models\CreateBaselineResponse CreateBaseline(Models\CreateBaselineRequest $req) 创建基线标准
 * @method Models\CreateBillingInstanceSemiCheckTaskResponse CreateBillingInstanceSemiCheckTask(Models\CreateBillingInstanceSemiCheckTaskRequest $req) 创建纳管预检查任务
 * @method Models\CreateBillingPostpaidSWInstancesResponse CreateBillingPostpaidSWInstances(Models\CreateBillingPostpaidSWInstancesRequest $req) 创建按量计费的资源组纳管节点
 * @method Models\CreateBillingResourceGroupResponse CreateBillingResourceGroup(Models\CreateBillingResourceGroupRequest $req) 创建资源组
 * @method Models\CreateBillingResourceInstanceResponse CreateBillingResourceInstance(Models\CreateBillingResourceInstanceRequest $req) 真实下单购买节点请至控制台！
此接口仅用于校验子账号添加资源组节点资格(CAM鉴权)；
支持场景(资源组添加节点);
 * @method Models\CreateBillingResourceInstanceHealthCheckTaskResponse CreateBillingResourceInstanceHealthCheckTask(Models\CreateBillingResourceInstanceHealthCheckTaskRequest $req) 创建资源组节点健康检测任务
 * @method Models\CreateDataSourceResponse CreateDataSource(Models\CreateDataSourceRequest $req) 创建数据源
 * @method Models\CreateDatasetResponse CreateDataset(Models\CreateDatasetRequest $req) 创建数据集
 * @method Models\CreateEvaluationCustomSpecResponse CreateEvaluationCustomSpec(Models\CreateEvaluationCustomSpecRequest $req) 创建评测任务配置
 * @method Models\CreateEvaluationDatasetMetricsResponse CreateEvaluationDatasetMetrics(Models\CreateEvaluationDatasetMetricsRequest $req) 创建评测的数据集指标配置
备注：因为数据集可能含有15个指标，每个指标可能含有10个步骤，每个步骤可能最长可配置400000字符的脚本/打分模板。
因此需要单独创建每个数据集的配置，否则一个请求体可能装不下
 * @method Models\CreateEvaluationJudgeTemplateResponse CreateEvaluationJudgeTemplate(Models\CreateEvaluationJudgeTemplateRequest $req) 创建评测打分模板
 * @method Models\CreateEvaluationModelInfoResponse CreateEvaluationModelInfo(Models\CreateEvaluationModelInfoRequest $req) 创建一个供应商及其下至少一个模型配置，返回供应商 ID 和模型 ID 列表
 * @method Models\CreateEvaluationSetResponse CreateEvaluationSet(Models\CreateEvaluationSetRequest $req) 创建评测项
 * @method Models\CreateEvaluationTemplateResponse CreateEvaluationTemplate(Models\CreateEvaluationTemplateRequest $req) 创建评测模板
 * @method Models\CreateExportResponse CreateExport(Models\CreateExportRequest $req) 创建任务式建模训练任务，Notebook，在线服务和批量预测任务日志下载任务API
 * @method Models\CreateModelServiceResponse CreateModelService(Models\CreateModelServiceRequest $req) 用于创建、发布一个新的模型服务
 * @method Models\CreateModelServiceAuthTokenResponse CreateModelServiceAuthToken(Models\CreateModelServiceAuthTokenRequest $req) 创建一个 AuthToken
 * @method Models\CreateMountLimitResponse CreateMountLimit(Models\CreateMountLimitRequest $req) 创建挂载限制
 * @method Models\CreateNotebookResponse CreateNotebook(Models\CreateNotebookRequest $req) 创建Notebook
 * @method Models\CreateNotebookImageResponse CreateNotebookImage(Models\CreateNotebookImageRequest $req) 保存镜像
 * @method Models\CreateObjectiveEvaluationResponse CreateObjectiveEvaluation(Models\CreateObjectiveEvaluationRequest $req) 创建客观评测接口
 * @method Models\CreateObjectiveEvaluationDraftResponse CreateObjectiveEvaluationDraft(Models\CreateObjectiveEvaluationDraftRequest $req) 创建客观评测草稿
 * @method Models\CreatePerformanceEvaluationResponse CreatePerformanceEvaluation(Models\CreatePerformanceEvaluationRequest $req) 创建性能评测接口
 * @method Models\CreatePresignedNotebookUrlResponse CreatePresignedNotebookUrl(Models\CreatePresignedNotebookUrlRequest $req) 生成Notebook访问链接
 * @method Models\CreateRoleResponse CreateRole(Models\CreateRoleRequest $req) 创建自定义角色
 * @method Models\CreateSubjectiveEvaluationResponse CreateSubjectiveEvaluation(Models\CreateSubjectiveEvaluationRequest $req) 创建主观评测接口
 * @method Models\CreateTrainingModelResponse CreateTrainingModel(Models\CreateTrainingModelRequest $req) 导入模型
 * @method Models\CreateTrainingTaskResponse CreateTrainingTask(Models\CreateTrainingTaskRequest $req) 创建模型训练任务
 * @method Models\DeleteAggregatedMetricConfigResponse DeleteAggregatedMetricConfig(Models\DeleteAggregatedMetricConfigRequest $req) 删除聚合指标配置
 * @method Models\DeleteBaselineResponse DeleteBaseline(Models\DeleteBaselineRequest $req) 删除基线标准
 * @method Models\DeleteBillingResourceGroupResponse DeleteBillingResourceGroup(Models\DeleteBillingResourceGroupRequest $req) 删除资源组，支持场景：资源组下节点不存在部署中，运行中，释放中状态
 * @method Models\DeleteDataSourceResponse DeleteDataSource(Models\DeleteDataSourceRequest $req) 删除数据源
 * @method Models\DeleteDatasetResponse DeleteDataset(Models\DeleteDatasetRequest $req) 删除数据集
 * @method Models\DeleteEvaluationCustomSpecResponse DeleteEvaluationCustomSpec(Models\DeleteEvaluationCustomSpecRequest $req) 删除评测任务配置
 * @method Models\DeleteEvaluationJudgeTemplateResponse DeleteEvaluationJudgeTemplate(Models\DeleteEvaluationJudgeTemplateRequest $req) 删除评测打分模板
 * @method Models\DeleteEvaluationModelInfoResponse DeleteEvaluationModelInfo(Models\DeleteEvaluationModelInfoRequest $req) 按供应商删除待评测模型服务配置，并同步删除其下所属模型
 * @method Models\DeleteEvaluationSetResponse DeleteEvaluationSet(Models\DeleteEvaluationSetRequest $req) 删除评测项
 * @method Models\DeleteEvaluationTemplateResponse DeleteEvaluationTemplate(Models\DeleteEvaluationTemplateRequest $req) 删除评测模板
 * @method Models\DeleteExportResponse DeleteExport(Models\DeleteExportRequest $req) 删除任务式建模训练任务，Notebook，在线服务和批量预测任务日志导出任务API
 * @method Models\DeleteModelServiceResponse DeleteModelService(Models\DeleteModelServiceRequest $req) 根据服务id删除模型服务
 * @method Models\DeleteModelServiceAuthTokenResponse DeleteModelServiceAuthToken(Models\DeleteModelServiceAuthTokenRequest $req) 删除一个 AuthToken
 * @method Models\DeleteModelServiceGroupResponse DeleteModelServiceGroup(Models\DeleteModelServiceGroupRequest $req) 根据服务组id删除服务组下所有模型服务
 * @method Models\DeleteMountLimitResponse DeleteMountLimit(Models\DeleteMountLimitRequest $req) 删除挂载限制。注意：删除挂载限制后，该存储对应的所有数据源也会被删除
 * @method Models\DeleteNotebookResponse DeleteNotebook(Models\DeleteNotebookRequest $req) 删除Notebook
 * @method Models\DeleteObjectiveEvaluationResponse DeleteObjectiveEvaluation(Models\DeleteObjectiveEvaluationRequest $req) 删除客观评测接口
 * @method Models\DeletePerformanceEvaluationResponse DeletePerformanceEvaluation(Models\DeletePerformanceEvaluationRequest $req) 删除性能评测接口
 * @method Models\DeleteRoleResponse DeleteRole(Models\DeleteRoleRequest $req) 删除权限角色
 * @method Models\DeleteSubjectiveEvaluationResponse DeleteSubjectiveEvaluation(Models\DeleteSubjectiveEvaluationRequest $req) 删除主观评测接口
 * @method Models\DeleteTrainingModelResponse DeleteTrainingModel(Models\DeleteTrainingModelRequest $req) 删除模型
 * @method Models\DeleteTrainingModelVersionResponse DeleteTrainingModelVersion(Models\DeleteTrainingModelVersionRequest $req) 删除模型版本
 * @method Models\DeleteTrainingTaskResponse DeleteTrainingTask(Models\DeleteTrainingTaskRequest $req) 删除训练任务
 * @method Models\DeleteUploadedAggregatedMetricsFileResponse DeleteUploadedAggregatedMetricsFile(Models\DeleteUploadedAggregatedMetricsFileRequest $req) 删除已上传的聚合指标配置文件
 * @method Models\DeleteUploadedDatasetMetricsFileResponse DeleteUploadedDatasetMetricsFile(Models\DeleteUploadedDatasetMetricsFileRequest $req) 删除已上传的指标配置文件
 * @method Models\DescribeAccessRulesResponse DescribeAccessRules(Models\DescribeAccessRulesRequest $req) 列取访问权限规则列表
 * @method Models\DescribeAggregatedMetricConfigsResponse DescribeAggregatedMetricConfigs(Models\DescribeAggregatedMetricConfigsRequest $req) 获取聚合指标配置
 * @method Models\DescribeAggregatedMetricsFilesCredentialResponse DescribeAggregatedMetricsFilesCredential(Models\DescribeAggregatedMetricsFilesCredentialRequest $req) 获取聚合指标配置文件上传密钥
 * @method Models\DescribeAggregatedMetricsOutputFileResponse DescribeAggregatedMetricsOutputFile(Models\DescribeAggregatedMetricsOutputFileRequest $req) 获取聚合指标对比结果
 * @method Models\DescribeAnnotatedTaskListResponse DescribeAnnotatedTaskList(Models\DescribeAnnotatedTaskListRequest $req) 本接口（DescribeAnnotatedTaskList）用于查询用户标注任务详细信息列表；支持各种过滤条件；
 * @method Models\DescribeAvailableSWInstancesResponse DescribeAvailableSWInstances(Models\DescribeAvailableSWInstancesRequest $req) 获取可纳管实例
 * @method Models\DescribeBaselineComparisonDataResponse DescribeBaselineComparisonData(Models\DescribeBaselineComparisonDataRequest $req) 按已选基线查询可对比的评测项、指标选项和基线指标值；任一基线不存在、无权限或类别为 CAPABILITY 时整体失败，不返回部分结果
 * @method Models\DescribeBaselineComparisonOverviewResponse DescribeBaselineComparisonOverview(Models\DescribeBaselineComparisonOverviewRequest $req) 查询基线标准模型能力对比的入口概览；不分页，统计和模型摘要覆盖调用方有读取权限的全部可对比基线，只统计类别为 QUALITY 或 EFFICIENCY 的基线
 * @method Models\DescribeBaselineListResponse DescribeBaselineList(Models\DescribeBaselineListRequest $req) 获取基线标准列表
 * @method Models\DescribeBillingPermissionResourceGroupsResponse DescribeBillingPermissionResourceGroups(Models\DescribeBillingPermissionResourceGroupsRequest $req) 获取有权限的资源组
 * @method Models\DescribeBillingResourceGroupResponse DescribeBillingResourceGroup(Models\DescribeBillingResourceGroupRequest $req) 查询资源组节点列表
 * @method Models\DescribeBillingResourceGroupAttachedWorkspacesResponse DescribeBillingResourceGroupAttachedWorkspaces(Models\DescribeBillingResourceGroupAttachedWorkspacesRequest $req) 查询资源组关联的工作空间列表
 * @method Models\DescribeBillingResourceGroupRunningJobsResponse DescribeBillingResourceGroupRunningJobs(Models\DescribeBillingResourceGroupRunningJobsRequest $req) 查询资源组运行中的任务
 * @method Models\DescribeBillingResourceGroupsResponse DescribeBillingResourceGroups(Models\DescribeBillingResourceGroupsRequest $req) 查询资源组列表
 * @method Models\DescribeBillingResourceInstanceRunningJobsResponse DescribeBillingResourceInstanceRunningJobs(Models\DescribeBillingResourceInstanceRunningJobsRequest $req) 查询资源组节点运行中的任务
 * @method Models\DescribeBillingResourceInstanceStatusStatisticResponse DescribeBillingResourceInstanceStatusStatistic(Models\DescribeBillingResourceInstanceStatusStatisticRequest $req) 查询资源组节点状态统计
 * @method Models\DescribeBillingSpecsResponse DescribeBillingSpecs(Models\DescribeBillingSpecsRequest $req) 本接口(DescribeBillingSpecs) 提供查询计费项列表
 * @method Models\DescribeBillingSpecsPriceResponse DescribeBillingSpecsPrice(Models\DescribeBillingSpecsPriceRequest $req) 本接口(DescribeBillingSpecsPrice)用于查询按量计费计费项价格。
 * @method Models\DescribeBuildInImagesResponse DescribeBuildInImages(Models\DescribeBuildInImagesRequest $req) 获取内置镜像列表
 * @method Models\DescribeCVMSemiPrecheckResponse DescribeCVMSemiPrecheck(Models\DescribeCVMSemiPrecheckRequest $req) 在纳管CVM节点前，检查CVM节点的配置是否符合纳管要求
 * @method Models\DescribeComparisonResultsResponse DescribeComparisonResults(Models\DescribeComparisonResultsRequest $req) 对比大模型评测
 * @method Models\DescribeComparisonsOutputsResponse DescribeComparisonsOutputs(Models\DescribeComparisonsOutputsRequest $req) 下载对比结果
 * @method Models\DescribeCrossAccountLogHistogramResponse DescribeCrossAccountLogHistogram(Models\DescribeCrossAccountLogHistogramRequest $req) 获取跨账号日志数量直方图
 * @method Models\DescribeCrossAccountLogsResponse DescribeCrossAccountLogs(Models\DescribeCrossAccountLogsRequest $req) 跨账号检索分析日志
 * @method Models\DescribeCrossAccountLogsetsResponse DescribeCrossAccountLogsets(Models\DescribeCrossAccountLogsetsRequest $req) 获取跨账号日志集列表
 * @method Models\DescribeCrossAccountTopicsResponse DescribeCrossAccountTopics(Models\DescribeCrossAccountTopicsRequest $req) 获取跨账号日志主题列表
 * @method Models\DescribeDataSourceResponse DescribeDataSource(Models\DescribeDataSourceRequest $req) 获取数据源详情
 * @method Models\DescribeDataSourcesResponse DescribeDataSources(Models\DescribeDataSourcesRequest $req) 获取数据源列表
 * @method Models\DescribeDatasetMetricsFilesCredentialResponse DescribeDatasetMetricsFilesCredential(Models\DescribeDatasetMetricsFilesCredentialRequest $req) 获取上传指标配置COS临时目录凭证
 * @method Models\DescribeDatasetsResponse DescribeDatasets(Models\DescribeDatasetsRequest $req) 查询数据集列表
 * @method Models\DescribeEvaluationBuiltInDatasetsResponse DescribeEvaluationBuiltInDatasets(Models\DescribeEvaluationBuiltInDatasetsRequest $req) 获取内置评测集
 * @method Models\DescribeEvaluationComparisonContextResponse DescribeEvaluationComparisonContext(Models\DescribeEvaluationComparisonContextRequest $req) 按已选模型返回模板清单、对比分组的执行记录候选与评测项指标选项；Models 与 ModelTemplateSelections 必须且只能填写一个
 * @method Models\DescribeEvaluationComparisonModelListResponse DescribeEvaluationComparisonModelList(Models\DescribeEvaluationComparisonModelListRequest $req) 按模型身份聚合评测模板任务，返回可参与任务报告对比的模型列表；筛选在服务端聚合与分页之前生效
 * @method Models\DescribeEvaluationComparisonResultsResponse DescribeEvaluationComparisonResults(Models\DescribeEvaluationComparisonResultsRequest $req) 按执行记录、模型下标和评测项指标范围查询对比取值；任一执行记录不存在、无权限或模型下标越界时整体失败，不返回部分结果
 * @method Models\DescribeEvaluationCustomSpecListResponse DescribeEvaluationCustomSpecList(Models\DescribeEvaluationCustomSpecListRequest $req) 获取评测任务配置
 * @method Models\DescribeEvaluationDatasetMetricsResponse DescribeEvaluationDatasetMetrics(Models\DescribeEvaluationDatasetMetricsRequest $req) 获取指标配置详情（根据指标配置ID）
 * @method Models\DescribeEvaluationJudgeAdjustmentAsyncResponseResponse DescribeEvaluationJudgeAdjustmentAsyncResponse(Models\DescribeEvaluationJudgeAdjustmentAsyncResponseRequest $req) 获取指标调试待评测服务响应：获取异步结果
 * @method Models\DescribeEvaluationJudgeAdjustmentAsyncScoreResponse DescribeEvaluationJudgeAdjustmentAsyncScore(Models\DescribeEvaluationJudgeAdjustmentAsyncScoreRequest $req) 获取指标调试的异步打分：获取异步结果
 * @method Models\DescribeEvaluationJudgeAdjustmentResponseResponse DescribeEvaluationJudgeAdjustmentResponse(Models\DescribeEvaluationJudgeAdjustmentResponseRequest $req) 获取指标调试待评测服务响应：创建异步请求
 * @method Models\DescribeEvaluationJudgeAdjustmentScoreResponse DescribeEvaluationJudgeAdjustmentScore(Models\DescribeEvaluationJudgeAdjustmentScoreRequest $req) 获取指标调试的异步打分：创建异步请求
 * @method Models\DescribeEvaluationJudgeTemplateContentResponse DescribeEvaluationJudgeTemplateContent(Models\DescribeEvaluationJudgeTemplateContentRequest $req) 获取评测打分模板内容
 * @method Models\DescribeEvaluationJudgeTemplateListResponse DescribeEvaluationJudgeTemplateList(Models\DescribeEvaluationJudgeTemplateListRequest $req) 获取评测打分模板名称列表
 * @method Models\DescribeEvaluationModelInfoListResponse DescribeEvaluationModelInfoList(Models\DescribeEvaluationModelInfoListRequest $req) 按 BY_SUPPLIER 或 BY_MODEL 查询待评测模型服务配置；响应不返回鉴权值
 * @method Models\DescribeEvaluationPathNameResponse DescribeEvaluationPathName(Models\DescribeEvaluationPathNameRequest $req) 查询评测路径名称
 * @method Models\DescribeEvaluationSetListResponse DescribeEvaluationSetList(Models\DescribeEvaluationSetListRequest $req) 获取评测项
 * @method Models\DescribeEvaluationSummariesResponse DescribeEvaluationSummaries(Models\DescribeEvaluationSummariesRequest $req) 获取评测结果
 * @method Models\DescribeEvaluationTemplateListResponse DescribeEvaluationTemplateList(Models\DescribeEvaluationTemplateListRequest $req) 获取评测模板
 * @method Models\DescribeEvaluationsMetricsResponse DescribeEvaluationsMetrics(Models\DescribeEvaluationsMetricsRequest $req) 获取评测任务对应的所有评测指标
 * @method Models\DescribeEventsResponse DescribeEvents(Models\DescribeEventsRequest $req) 获取任务式建模训练任务，Notebook，在线服务和批量预测任务的事件API
 * @method Models\DescribeExportResponse DescribeExport(Models\DescribeExportRequest $req) 查看任务式建模训练任务，Notebook，在线服务和批量预测任务日志下载任务状态API
 * @method Models\DescribeInferTemplatesResponse DescribeInferTemplates(Models\DescribeInferTemplatesRequest $req) 已废弃，收敛到统一接口

查询推理镜像模板
 * @method Models\DescribeJudgeTemplateHintsResponse DescribeJudgeTemplateHints(Models\DescribeJudgeTemplateHintsRequest $req) 获取打分模板输入提示
 * @method Models\DescribeJudgedDatumResponse DescribeJudgedDatum(Models\DescribeJudgedDatumRequest $req) 获取评测后单条评测数据集内容
 * @method Models\DescribeJudgedDatumScoringDetailResponse DescribeJudgedDatumScoringDetail(Models\DescribeJudgedDatumScoringDetailRequest $req) 获取单条评测结果详情
 * @method Models\DescribeLLMAPIConnectivityResponse DescribeLLMAPIConnectivity(Models\DescribeLLMAPIConnectivityRequest $req) 模型评测第三方API连通性测试
 * @method Models\DescribeLatestComparisonEvaluationsResponse DescribeLatestComparisonEvaluations(Models\DescribeLatestComparisonEvaluationsRequest $req) 获取该子用户上一次的模型对比情况，包括所选的任务，以及对应任务包含的模型、CFS评测集/开源数据集
 * @method Models\DescribeLogsResponse DescribeLogs(Models\DescribeLogsRequest $req) 获取任务式建模训练任务，Notebook，在线服务和批量预测任务的日志API
 * @method Models\DescribeModelAccelerateTaskResponse DescribeModelAccelerateTask(Models\DescribeModelAccelerateTaskRequest $req) 查询模型优化任务详情
 * @method Models\DescribeModelAccelerateVersionsResponse DescribeModelAccelerateVersions(Models\DescribeModelAccelerateVersionsRequest $req) 模型加速之后的模型版本列表
 * @method Models\DescribeModelServiceResponse DescribeModelService(Models\DescribeModelServiceRequest $req) 查询单个服务
 * @method Models\DescribeModelServiceCallInfoResponse DescribeModelServiceCallInfo(Models\DescribeModelServiceCallInfoRequest $req) 展示服务的调用信息
 * @method Models\DescribeModelServiceGroupResponse DescribeModelServiceGroup(Models\DescribeModelServiceGroupRequest $req) 查询单个服务组
 * @method Models\DescribeModelServiceGroupsResponse DescribeModelServiceGroups(Models\DescribeModelServiceGroupsRequest $req) 列举在线推理服务组
 * @method Models\DescribeModelServiceHotUpdatedResponse DescribeModelServiceHotUpdated(Models\DescribeModelServiceHotUpdatedRequest $req) 用于查询模型服务能否开启热更新
 * @method Models\DescribeMountInstanceResponse DescribeMountInstance(Models\DescribeMountInstanceRequest $req) DescribeMountInstance
 * @method Models\DescribeMountInstancesResponse DescribeMountInstances(Models\DescribeMountInstancesRequest $req) 非数据源挂载时获取实例列表
 * @method Models\DescribeMountLimitsResponse DescribeMountLimits(Models\DescribeMountLimitsRequest $req) 获取挂载限制列表
 * @method Models\DescribeNotebookResponse DescribeNotebook(Models\DescribeNotebookRequest $req) Notebook详情
 * @method Models\DescribeNotebooksResponse DescribeNotebooks(Models\DescribeNotebooksRequest $req) Notebook列表
 * @method Models\DescribeObjectiveEvaluationResponse DescribeObjectiveEvaluation(Models\DescribeObjectiveEvaluationRequest $req) 获取客观评测详情
 * @method Models\DescribeObjectiveEvaluationDraftResponse DescribeObjectiveEvaluationDraft(Models\DescribeObjectiveEvaluationDraftRequest $req) 获取客观评测草稿
 * @method Models\DescribeObjectiveEvaluationMetricsResponse DescribeObjectiveEvaluationMetrics(Models\DescribeObjectiveEvaluationMetricsRequest $req) 获取自动评测整体指标
 * @method Models\DescribeObjectiveEvaluationOutputsResponse DescribeObjectiveEvaluationOutputs(Models\DescribeObjectiveEvaluationOutputsRequest $req) 获取客观评测模型推理输出
 * @method Models\DescribeObjectiveEvaluationProgressResponse DescribeObjectiveEvaluationProgress(Models\DescribeObjectiveEvaluationProgressRequest $req) 获取客观评测推理进度
 * @method Models\DescribeObjectiveEvaluationReuseCandidatesResponse DescribeObjectiveEvaluationReuseCandidates(Models\DescribeObjectiveEvaluationReuseCandidatesRequest $req) 获取自动评测复用已有结果的 execution 候选
 * @method Models\DescribeObjectiveEvaluationsResponse DescribeObjectiveEvaluations(Models\DescribeObjectiveEvaluationsRequest $req) 获取客观评测任务列表
 * @method Models\DescribePerformanceEvaluationResponse DescribePerformanceEvaluation(Models\DescribePerformanceEvaluationRequest $req) 获取性能评测详情
 * @method Models\DescribePerformanceEvaluationListResponse DescribePerformanceEvaluationList(Models\DescribePerformanceEvaluationListRequest $req) 获取性能评测任务列表
 * @method Models\DescribePerformanceEvaluationMetricsResponse DescribePerformanceEvaluationMetrics(Models\DescribePerformanceEvaluationMetricsRequest $req) 获取性能评测整体结果
 * @method Models\DescribePerformanceEvaluationOutputsResponse DescribePerformanceEvaluationOutputs(Models\DescribePerformanceEvaluationOutputsRequest $req) 获取性能评测结果下载链接
 * @method Models\DescribePerformanceEvaluationReuseCandidatesResponse DescribePerformanceEvaluationReuseCandidates(Models\DescribePerformanceEvaluationReuseCandidatesRequest $req) 获取性能评测复用已有结果的执行记录候选结果
 * @method Models\DescribePlatformImagesResponse DescribePlatformImages(Models\DescribePlatformImagesRequest $req) 查询平台镜像信息
 * @method Models\DescribePresetImageListResponse DescribePresetImageList(Models\DescribePresetImageListRequest $req) 该接口用于查询内置镜像列表
 * @method Models\DescribePublicAlgoVersionListResponse DescribePublicAlgoVersionList(Models\DescribePublicAlgoVersionListRequest $req) 公共算法版本列表
 * @method Models\DescribeRoleResponse DescribeRole(Models\DescribeRoleRequest $req) 获取角色详情
 * @method Models\DescribeRoleUsersResponse DescribeRoleUsers(Models\DescribeRoleUsersRequest $req) 获取角色下已授权的用户列表
 * @method Models\DescribeRolesResponse DescribeRoles(Models\DescribeRolesRequest $req) 获取角色列表
 * @method Models\DescribeScoringDetailResponse DescribeScoringDetail(Models\DescribeScoringDetailRequest $req) 获取打分页面的信息
 * @method Models\DescribeSubAccountLinuxUserInfosResponse DescribeSubAccountLinuxUserInfos(Models\DescribeSubAccountLinuxUserInfosRequest $req) 批量查询子账号Linux用户信息
 * @method Models\DescribeSubjectiveEvaluationResponse DescribeSubjectiveEvaluation(Models\DescribeSubjectiveEvaluationRequest $req) 获取主观评测详情
 * @method Models\DescribeSubjectiveEvaluationOutputsResponse DescribeSubjectiveEvaluationOutputs(Models\DescribeSubjectiveEvaluationOutputsRequest $req) 获取主观评测模型推理输出
 * @method Models\DescribeSubjectiveEvaluationProgressResponse DescribeSubjectiveEvaluationProgress(Models\DescribeSubjectiveEvaluationProgressRequest $req) 获取主观评测推理进度接口
 * @method Models\DescribeSubjectiveEvaluationsResponse DescribeSubjectiveEvaluations(Models\DescribeSubjectiveEvaluationsRequest $req) 获取主观评测任务列表
 * @method Models\DescribeTrainingModelVersionResponse DescribeTrainingModelVersion(Models\DescribeTrainingModelVersionRequest $req) 查询模型版本
 * @method Models\DescribeTrainingModelVersionsResponse DescribeTrainingModelVersions(Models\DescribeTrainingModelVersionsRequest $req) 模型版本列表
 * @method Models\DescribeTrainingTaskResponse DescribeTrainingTask(Models\DescribeTrainingTaskRequest $req) 训练任务详情
 * @method Models\DescribeTrainingTaskPodUrlResponse DescribeTrainingTaskPodUrl(Models\DescribeTrainingTaskPodUrlRequest $req) 获取单个训练任务实例的登录链接
 * @method Models\DescribeTrainingTaskPodsResponse DescribeTrainingTaskPods(Models\DescribeTrainingTaskPodsRequest $req) 训练任务pod列表
 * @method Models\DescribeTrainingTasksResponse DescribeTrainingTasks(Models\DescribeTrainingTasksRequest $req) 训练任务列表
 * @method Models\DescribeUploadedAggregatedMetricsConfigResponse DescribeUploadedAggregatedMetricsConfig(Models\DescribeUploadedAggregatedMetricsConfigRequest $req) 获取已上传文件解析后的指标配置
 * @method Models\DescribeUploadedAggregatedMetricsFilesResponse DescribeUploadedAggregatedMetricsFiles(Models\DescribeUploadedAggregatedMetricsFilesRequest $req) 获取已上传的聚合指标配置文件
 * @method Models\DescribeUploadedDatasetMetricsConfigResponse DescribeUploadedDatasetMetricsConfig(Models\DescribeUploadedDatasetMetricsConfigRequest $req) 获取已上传文件解析后的指标配置
 * @method Models\DescribeUploadedDatasetMetricsFilesResponse DescribeUploadedDatasetMetricsFiles(Models\DescribeUploadedDatasetMetricsFilesRequest $req) 获取已上传的指标配置文件
 * @method Models\DescribeWorkspaceResponse DescribeWorkspace(Models\DescribeWorkspaceRequest $req) 查询工作空间详情
 * @method Models\DescribeWorkspaceMembersResponse DescribeWorkspaceMembers(Models\DescribeWorkspaceMembersRequest $req) 查询空间成员列表
 * @method Models\DescribeWorkspaceQuotaUsageResponse DescribeWorkspaceQuotaUsage(Models\DescribeWorkspaceQuotaUsageRequest $req) ## DescribeWorkspaceQuotaUsage 接口文档

### 接口描述
查询工作空间配额用量信息。该接口用于查询指定工作空间下某个子账号的配额使用情况，支持多种配额类型（CBS存储配额、Notebook开发机数量配额、托管按量资源规格限制）。

### 错误码

| 错误码 | 说明 |
|--------|------|
| InvalidParameterValue | 参数值无效（如必填参数为空、QuotaType不在枚举范围内） |
| FailedOperation.QueryDatabaseFail | 数据库查询失败 |

### 示例

**请求示例**：
```json
{
  "QuotaType": "Notebook",
  "SupervisorUin": "100012345678",
  "SupervisorSubUin": "100012345679",
  "TiProjectId": "ti-proj-123456"
}
```

**响应示例**：
```json
{
  "QuotaType": "Notebook",
  "QuotaEnabled": true,
  "TotalQuota": 10,
  "UsedQuota": 3,
}
```
 * @method Models\DescribeWorkspaceQuotasResponse DescribeWorkspaceQuotas(Models\DescribeWorkspaceQuotasRequest $req) # DescribeWorkspaceQuotas 接口文档

## 接口描述

查询指定工作空间下的配额配置和配额列表。该接口用于获取主账号在某个工作空间下的配额管理配置，包括是否启用配额管理、默认配额值以及针对子账号或用户组的具体配额分配情况。

支持三种配额类型：
- **CBS**：CBS存储配额管理
- **Notebook**：开发机数量配额管理
- **PostPaySpec**：托管按量资源规格限制



## 请求参数

### 公共参数（HTTP Header）
| 参数名 | 类型 | 必填 | 描述 |
|--------|------|------|------|
| X-TC-Uin | string | 是 | 主账号Uin |
| X-TC-ProjectId | uint32 | 是 | 工作空间ID |

### 请求体参数
| 参数名 | 类型 | 必填 | 描述 |
|--------|------|------|------|
| QuotaType | string | 是 | 配额类型，可选值：<br>- `CBS`：CBS存储配额<br>- `Notebook`：开发机数量配额<br>- `PostPaySpec`：托管按量资源规格限制 |

## 响应参数

| 参数名 | 类型 | 描述 |
|--------|------|------|
| QuotaType | string | 配额类型 |
| QuotaEnabled | bool | 是否启用配额管理功能 |
| DefaultQuota | WorkspaceQuota | 默认配额配置（当QuotaEnabled为false时为空对象） |
| Quotas | ][WorkspaceQuota | 配额列表，包含所有子账号或用户组的配额配置（仅当QuotaEnabled为true时返回） |

### WorkspaceQuota

| 参数名 | 类型 | 描述 |
|--------|------|------|
| Id | string | 配额ID，格式：<br>- 用户配额：`{quota_type}-{uin}-{subuin}-{TiProjectId}`<br>- 用户组配额：`{quota_type}-{uin}-{groupid}-{TiProjectId}`<br>- 默认配额：`{quota_type}-{uin}-default-{TiProjectId}` |
| QuotaType | string | 配额类型 |
| Uin | string | 主账号Uin |
| SubUin | string | 子账号Uin（当TargetType为USER时有值） |
| SubUinName | string | 子账号名称（当TargetType为USER时有值） |
| QuotaValue | uint32 | 配额值：<br>- CBS：容量（GiB），默认100，范围10-10000<br>- Notebook：数量（个），默认1，范围1-999<br>- PostPaySpec：无意义，关注QuotaData字段 |
| QuotaData | []string | 配额数据（JSON数组格式）：<br>- 当QuotaType为PostPaySpec时，存储允许使用的规格ID列表 |
| TargetType | string | 配额目标类型：<br>- `USER`：用户配额<br>- `USER_GROUP`：用户组配额 |
| GroupId | string | 用户组ID（当TargetType为USER_GROUP时有值） |
| GroupName | string | 用户组名称（当TargetType为USER_GROUP时有值） |
| TiProjectId | string | 工作空间ID |

## 业务逻辑

1. **参数校验**：验证QuotaType参数是否合法
2. **查询配额配置**：根据主账号Uin、工作空间ID和配额类型查询配额配置
3. **配置不存在**：
   - 返回系统默认的配额启用状态和默认配额值
   - CBS默认启用，默认值100GiB
   - Notebook默认启用，默认值1个
   - PostPaySpec默认不启用
4. **配置存在但未启用**：
   - QuotaEnabled返回false
   - DefaultQuota返回空对象
   - Quotas不返回
5. **配置存在且已启用**：
   - QuotaEnabled返回true
   - DefaultQuota返回配置的默认配额值
   - Quotas返回所有子账号或用户组的配额列表
   - 自动反序列化QuotaData字段（JSON数组）

## 使用场景

1. **配额管理页面初始化**：获取当前工作空间的配额配置状态
2. **配额列表展示**：展示所有子账号或用户组的配额分配情况
3. **配额编辑前查询**：在修改配额前获取当前配置
4. **权限控制判断**：判断是否启用了配额管理功能

## 错误码

| 错误码 | 描述 | 解决方案 |
|--------|------|----------|
| InvalidParameterValue | 参数值错误 | 检查QuotaType参数是否为合法值（CBS/Notebook/PostPaySpec） |
| FailedOperation.QueryDatabaseFail | 数据库查询失败 | 稍后重试或联系管理员 |

## 请求示例

```json
{
  "QuotaType": "CBS"
}
```

**HTTP Header:**
```
X-TC-Uin: 100012345678
X-TC-ProjectId: 123456
```

## 响应示例

### 示例1：配额已启用且有配额列表

```json
{
  "QuotaType": "CBS",
  "QuotaEnabled": true,
  "DefaultQuota": {
    "Id": "CBS-100012345678-default-123456",
    "QuotaType": "CBS",
    "Uin": "100012345678",
    "SubUin": "",
    "SubUinName": "",
    "QuotaValue": 100,
    "QuotaData": [],
    "TargetType": "",
    "GroupId": "",
    "GroupName": "",
    "TiProjectId": "123456"
  },
  "Quotas": [
    {
      "Id": "CBS-100012345678-100012345679-123456",
      "QuotaType": "CBS",
      "Uin": "100012345678",
      "SubUin": "100012345679",
      "SubUinName": "张三",
      "QuotaValue": 200,
      "QuotaData": [],
      "TargetType": "USER",
      "GroupId": "",
      "GroupName": "",
      "TiProjectId": "123456"
    },
    {
      "Id": "CBS-100012345678-group001-123456",
      "QuotaType": "CBS",
      "Uin": "100012345678",
      "SubUin": "",
      "SubUinName": "",
      "QuotaValue": 500,
      "QuotaData": [],
      "TargetType": "USER_GROUP",
      "GroupId": "group001",
      "GroupName": "开发组",
      "TiProjectId": "123456"
    }
  ]
}
```

### 示例2：配额未启用

```json
{
  "QuotaType": "PostPaySpec",
  "QuotaEnabled": false,
  "DefaultQuota": {},
  "Quotas": []
}
```

### 示例3：PostPaySpec类型配额（带QuotaData）

```json
{
  "QuotaType": "PostPaySpec",
  "QuotaEnabled": true,
  "DefaultQuota": {
    "Id": "PostPaySpec-100012345678-default-123456",
    "QuotaType": "PostPaySpec",
    "Uin": "100012345678",
    "SubUin": "",
    "SubUinName": "",
    "QuotaValue": 0,
    "QuotaData": ["spec-001", "spec-002", "spec-003"],
    "TargetType": "",
    "GroupId": "",
    "GroupName": "",
    "TiProjectId": "123456"
  },
  "Quotas": [
    {
      "Id": "PostPaySpec-100012345678-100012345679-123456",
      "QuotaType": "PostPaySpec",
      "Uin": "100012345678",
      "SubUin": "100012345679",
      "SubUinName": "李四",
      "QuotaValue": 0,
      "QuotaData": ["spec-001", "spec-002"],
      "TargetType": "USER",
      "GroupId": "",
      "GroupName": "",
      "TiProjectId": "123456"
    }
  ]
}
```

## 注意事项

1. **配额继承规则**：
   - 如果子账号或用户组没有单独配置配额，则使用DefaultQuota的值
   - 用户组配额优先级高于默认配额，用户配额优先级最高

2. **QuotaData字段**：
   - 仅在QuotaType为PostPaySpec时有实际意义
   - 存储的是允许使用的规格ID列表
   - 其他类型的配额该字段为空数组

3. **TargetType字段**：
   - DefaultQuota的TargetType为空字符串
   - Quotas列表中的每个配额都有明确的TargetType

4. **配额值单位**：
   - CBS配额：GiB（1 GiB = 1024 MiB）
   - Notebook配额：个数

5. **性能优化**：
   - 接口会一次性返回所有配额列表，避免多次查询
   - 建议前端做好缓存，减少重复请求
 * @method Models\DescribeWorkspacesResponse DescribeWorkspaces(Models\DescribeWorkspacesRequest $req) 查询工作空间列表
 * @method Models\DestroyBillingResourceResponse DestroyBillingResource(Models\DestroyBillingResourceRequest $req) 释放资源组节点; 适用场景：运行中和异常状态的节点
 * @method Models\EnableTrainingTaskClsConfigResponse EnableTrainingTaskClsConfig(Models\EnableTrainingTaskClsConfigRequest $req) 开启CLS日志投递
 * @method Models\ModifyBaselineResponse ModifyBaseline(Models\ModifyBaselineRequest $req) 编辑基线标准
 * @method Models\ModifyBillingResourceGroupResponse ModifyBillingResourceGroup(Models\ModifyBillingResourceGroupRequest $req) 更新资源组名称以及标签绑定
 * @method Models\ModifyBillingResourceGroupAttachedWorkspacesResponse ModifyBillingResourceGroupAttachedWorkspaces(Models\ModifyBillingResourceGroupAttachedWorkspacesRequest $req) 修改资源组关联的工作空间列表
 * @method Models\ModifyBillingResourceGroupContainerNetworkResponse ModifyBillingResourceGroupContainerNetwork(Models\ModifyBillingResourceGroupContainerNetworkRequest $req) 更新第三方资源组独立容器网络配置
 * @method Models\ModifyBillingResourceGroupEnableModelsResponse ModifyBillingResourceGroupEnableModels(Models\ModifyBillingResourceGroupEnableModelsRequest $req) 更新资源组可用模块
 * @method Models\ModifyBillingResourceGroupHotBackupResponse ModifyBillingResourceGroupHotBackup(Models\ModifyBillingResourceGroupHotBackupRequest $req) 更新是否热备资源组
 * @method Models\ModifyBillingResourceGroupPresetResourceResponse ModifyBillingResourceGroupPresetResource(Models\ModifyBillingResourceGroupPresetResourceRequest $req) 更新资源组预设资源
 * @method Models\ModifyBillingResourceGroupQuotaResponse ModifyBillingResourceGroupQuota(Models\ModifyBillingResourceGroupQuotaRequest $req) 修改资源组配额
 * @method Models\ModifyBillingResourceGroupScheduleStrategyResponse ModifyBillingResourceGroupScheduleStrategy(Models\ModifyBillingResourceGroupScheduleStrategyRequest $req) 更新资源组资源出借范围、调度策略、回收策略
 * @method Models\ModifyBillingResourceGroupSpaceEditEnabledResponse ModifyBillingResourceGroupSpaceEditEnabled(Models\ModifyBillingResourceGroupSpaceEditEnabledRequest $req) 修改资源组空间内编辑开关
 * @method Models\ModifyEvaluationModelInfoResponse ModifyEvaluationModelInfo(Models\ModifyEvaluationModelInfoRequest $req) 编辑待评测模型服务配置；按供应商编辑与单独编辑模型互斥，Supplier 与 ModelInfo 必须且只能填写一个
 * @method Models\ModifyEvaluationSetResponse ModifyEvaluationSet(Models\ModifyEvaluationSetRequest $req) 编辑评测项
 * @method Models\ModifyEvaluationTemplateResponse ModifyEvaluationTemplate(Models\ModifyEvaluationTemplateRequest $req) 编辑评测模板
 * @method Models\ModifyModelServiceResponse ModifyModelService(Models\ModifyModelServiceRequest $req) 用于更新模型服务
 * @method Models\ModifyModelServiceAuthTokenResponse ModifyModelServiceAuthToken(Models\ModifyModelServiceAuthTokenRequest $req) 修改一个 AuthToken
 * @method Models\ModifyModelServiceAuthorizationResponse ModifyModelServiceAuthorization(Models\ModifyModelServiceAuthorizationRequest $req) 修改服务鉴权配置
 * @method Models\ModifyNotebookResponse ModifyNotebook(Models\ModifyNotebookRequest $req) 修改Notebook
 * @method Models\ModifyNotebookTagsResponse ModifyNotebookTags(Models\ModifyNotebookTagsRequest $req) 修改Notebook标签
 * @method Models\ModifyObjectiveEvaluationResponse ModifyObjectiveEvaluation(Models\ModifyObjectiveEvaluationRequest $req) 编辑客观评测接口
 * @method Models\ModifyObjectiveEvaluationMetricsWeightsResponse ModifyObjectiveEvaluationMetricsWeights(Models\ModifyObjectiveEvaluationMetricsWeightsRequest $req) 修改评测整体指标权重
 * @method Models\ModifyObjectiveEvaluationNameResponse ModifyObjectiveEvaluationName(Models\ModifyObjectiveEvaluationNameRequest $req) 修改客观评测名称
 * @method Models\ModifyObjevalTagsResponse ModifyObjevalTags(Models\ModifyObjevalTagsRequest $req) 修改客观评测任务标签
 * @method Models\ModifyPerformanceEvaluationResponse ModifyPerformanceEvaluation(Models\ModifyPerformanceEvaluationRequest $req) 修改性能评测接口
 * @method Models\ModifyPerformanceEvaluationConclusionConfigResponse ModifyPerformanceEvaluationConclusionConfig(Models\ModifyPerformanceEvaluationConclusionConfigRequest $req) 编辑性能评测任务最终指标配置
 * @method Models\ModifyRoleResponse ModifyRole(Models\ModifyRoleRequest $req) 修改自定义角色
 * @method Models\ModifyRoleAccessRulesResponse ModifyRoleAccessRules(Models\ModifyRoleAccessRulesRequest $req) 修改自定义角色的权限规则
 * @method Models\ModifyRoleUserGrantResponse ModifyRoleUserGrant(Models\ModifyRoleUserGrantRequest $req) 修改角色下用户的授权状态
 * @method Models\ModifyServiceGroupWeightsResponse ModifyServiceGroupWeights(Models\ModifyServiceGroupWeightsRequest $req) 更新推理服务组流量分配
 * @method Models\ModifySubevalTagsResponse ModifySubevalTags(Models\ModifySubevalTagsRequest $req) 修改主观评测任务标签
 * @method Models\ModifySubjectiveEvaluationResponse ModifySubjectiveEvaluation(Models\ModifySubjectiveEvaluationRequest $req) 编辑主观评测接口
 * @method Models\ModifySubjectiveEvaluationNameResponse ModifySubjectiveEvaluationName(Models\ModifySubjectiveEvaluationNameRequest $req) 修改主观评测名称
 * @method Models\ModifyTrainingTaskSchedulingPolicyResponse ModifyTrainingTaskSchedulingPolicy(Models\ModifyTrainingTaskSchedulingPolicyRequest $req) 更新训练任务的调度策略
 * @method Models\ModifyUserGrantResponse ModifyUserGrant(Models\ModifyUserGrantRequest $req) 更新用户授权
 * @method Models\ModifyWorkspaceMembersResponse ModifyWorkspaceMembers(Models\ModifyWorkspaceMembersRequest $req) 更新空间用户列表
 * @method Models\PushTrainingMetricsResponse PushTrainingMetrics(Models\PushTrainingMetricsRequest $req) 上报训练自定义指标
 * @method Models\ReleaseBillingPostpaidSWInstancesResponse ReleaseBillingPostpaidSWInstances(Models\ReleaseBillingPostpaidSWInstancesRequest $req) 释放按量计费的纳管节点
 * @method Models\StartNotebookResponse StartNotebook(Models\StartNotebookRequest $req) 启动Notebook
 * @method Models\StartTrainingTaskResponse StartTrainingTask(Models\StartTrainingTaskRequest $req) 启动模型训练任务
 * @method Models\StopModelAccelerateTaskResponse StopModelAccelerateTask(Models\StopModelAccelerateTaskRequest $req) 停止模型加速任务
 * @method Models\StopNotebookResponse StopNotebook(Models\StopNotebookRequest $req) 停止Notebook
 * @method Models\StopObjectiveEvaluationResponse StopObjectiveEvaluation(Models\StopObjectiveEvaluationRequest $req) 停止客观评测接口
 * @method Models\StopPerformanceEvaluationResponse StopPerformanceEvaluation(Models\StopPerformanceEvaluationRequest $req) 停止性能评测接口
 * @method Models\StopSubjectiveEvaluationResponse StopSubjectiveEvaluation(Models\StopSubjectiveEvaluationRequest $req) 停止主观评测接口
 * @method Models\StopTrainingTaskResponse StopTrainingTask(Models\StopTrainingTaskRequest $req) 停止模型训练任务
 * @method Models\SubmitEvaluationScoreResponse SubmitEvaluationScore(Models\SubmitEvaluationScoreRequest $req) 对在线服务的回复进行打分
 * @method Models\UpdateDataSourceResponse UpdateDataSource(Models\UpdateDataSourceRequest $req) 更新数据源
 * @method Models\UpdateMountLimitResponse UpdateMountLimit(Models\UpdateMountLimitRequest $req) 创建挂载限制
 * @method Models\UpdateSubAccountLinuxUserInfoResponse UpdateSubAccountLinuxUserInfo(Models\UpdateSubAccountLinuxUserInfoRequest $req) 更新子账号Linux用户信息
 */

class TioneClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "tione.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "tione";

    /**
     * @var string
     */
    protected $version = "2021-11-11";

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
        $respClass = "TencentCloud"."\\".ucfirst("tione")."\\"."V20211111\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
