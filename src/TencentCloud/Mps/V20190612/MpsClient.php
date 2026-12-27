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

namespace TencentCloud\Mps\V20190612;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Mps\V20190612\Models as Models;

/**
 * @method Models\ActivateSSAIResponse ActivateSSAI(Models\ActivateSSAIRequest $req) 开通SSAI
 * @method Models\ActivateStreamPackageResponse ActivateStreamPackage(Models\ActivateStreamPackageRequest $req) 创建媒体封装用户。
 * @method Models\BatchDeleteStreamLinkFlowResponse BatchDeleteStreamLinkFlow(Models\BatchDeleteStreamLinkFlowRequest $req) 批量删除媒体传输流。
 * @method Models\BatchProcessMediaResponse BatchProcessMedia(Models\BatchProcessMediaRequest $req) 对 URL视频链接批量发起处理任务，功能包括：
智能字幕（语音全文、语音热词、语音翻译）
 * @method Models\BatchStartStreamLinkFlowResponse BatchStartStreamLinkFlow(Models\BatchStartStreamLinkFlowRequest $req) 批量启动媒体传输流。
 * @method Models\BatchStopStreamLinkFlowResponse BatchStopStreamLinkFlow(Models\BatchStopStreamLinkFlowRequest $req) 批量停止媒体传输流。
 * @method Models\ChangeVoiceResponse ChangeVoice(Models\ChangeVoiceRequest $req) 同步音色转换，根据输入音频和指定音色将输入音频转换为指定音色
 * @method Models\CloneViralResponse CloneViral(Models\CloneViralRequest $req) 爆款复刻。输入爆款参考视频+商品图，生成风格/节奏对齐的视频
 * @method Models\CloneVoiceResponse CloneVoice(Models\CloneVoiceRequest $req) 同步接口，使用该接口从参考音频克隆音色。克隆/设计音色数量上限默认100
 * @method Models\CreateAIAnalysisTemplateResponse CreateAIAnalysisTemplate(Models\CreateAIAnalysisTemplateRequest $req) 创建用户自定义内容分析模板，数量上限：50。
 * @method Models\CreateAIRecognitionTemplateResponse CreateAIRecognitionTemplate(Models\CreateAIRecognitionTemplateRequest $req) 创建用户自定义内容识别模板，数量上限：50。
 * @method Models\CreateAdaptiveDynamicStreamingTemplateResponse CreateAdaptiveDynamicStreamingTemplate(Models\CreateAdaptiveDynamicStreamingTemplateRequest $req) 创建转自适应码流模板，数量上限：100。
 * @method Models\CreateAgentRecordTaskResponse CreateAgentRecordTask(Models\CreateAgentRecordTaskRequest $req) 调用该接口，用于创建Agent录制任务。
 * @method Models\CreateAgentWhiteModelTaskResponse CreateAgentWhiteModelTask(Models\CreateAgentWhiteModelTaskRequest $req) 调用该接口，用于创建Agent白模任务。任务和产物只保留 14 天，如需长期保留请及时下载保存。
 * @method Models\CreateAiDramaTaskResponse CreateAiDramaTask(Models\CreateAiDramaTaskRequest $req) Ai漫剧工作流，输入剧本，自动拆分分镜，生成Ai漫剧
 * @method Models\CreateAiFissionTaskResponse CreateAiFissionTask(Models\CreateAiFissionTaskRequest $req) 创建ai视频裂变任务
 * @method Models\CreateAigcAudioTaskResponse CreateAigcAudioTask(Models\CreateAigcAudioTaskRequest $req) 调用该接口，用于创建AI生音频任务。
 * @method Models\CreateAigcImageTaskResponse CreateAigcImageTask(Models\CreateAigcImageTaskRequest $req) 调用该接口用于创建AIGC生图片任务。
 * @method Models\CreateAigcVideoTaskResponse CreateAigcVideoTask(Models\CreateAigcVideoTaskRequest $req) 调用该接口，用于创建AI生视频任务。
 * @method Models\CreateAnimatedGraphicsTemplateResponse CreateAnimatedGraphicsTemplate(Models\CreateAnimatedGraphicsTemplateRequest $req) 创建用户自定义转动图模板，数量上限：16。
 * @method Models\CreateAsrHotwordsResponse CreateAsrHotwords(Models\CreateAsrHotwordsRequest $req) 智能字幕新建热词库接口
 * @method Models\CreateBlindWatermarkTemplateResponse CreateBlindWatermarkTemplate(Models\CreateBlindWatermarkTemplateRequest $req) 创建用户自定义数字水印模板。
 * @method Models\CreateContentReviewTemplateResponse CreateContentReviewTemplate(Models\CreateContentReviewTemplateRequest $req) 创建用户自定义内容审核模板，数量上限：50。
 * @method Models\CreateDocToVideoTaskResponse CreateDocToVideoTask(Models\CreateDocToVideoTaskRequest $req) 创建 AIGC 文档生成视频任务
（使用 DescribeAigcTaskStatus 接口进行任务查询）
 * @method Models\CreateImageSpriteTemplateResponse CreateImageSpriteTemplate(Models\CreateImageSpriteTemplateRequest $req) 创建用户自定义雪碧图模板，数量上限：16。
 * @method Models\CreateLiveRecordTemplateResponse CreateLiveRecordTemplate(Models\CreateLiveRecordTemplateRequest $req) 创建直播录制模板
 * @method Models\CreateMediaEvaluationResponse CreateMediaEvaluation(Models\CreateMediaEvaluationRequest $req) 发起视频评测任务，功能包括：

1. 对一个原视频和多个转码后的视频进行评分。
2. 计算不同转码方式的 BD-Rate。
 * @method Models\CreateModelChatTaskResponse CreateModelChatTask(Models\CreateModelChatTaskRequest $req) 提交异步多模态理解任务，返回 TaskId
 * @method Models\CreatePersonSampleResponse CreatePersonSample(Models\CreatePersonSampleRequest $req) 该接口用于创建素材样本，用于通过五官定位等技术，进行内容识别、内容不适宜等视频处理。
 * @method Models\CreateProcessImageTemplateResponse CreateProcessImageTemplate(Models\CreateProcessImageTemplateRequest $req) 创建图片处理模板
 * @method Models\CreateProjectResponse CreateProject(Models\CreateProjectRequest $req) 剧集项目创建
 * @method Models\CreateQualityControlTemplateResponse CreateQualityControlTemplate(Models\CreateQualityControlTemplateRequest $req) 创建媒体质检模板，数量上限：50。
 * @method Models\CreateSampleSnapshotTemplateResponse CreateSampleSnapshotTemplate(Models\CreateSampleSnapshotTemplateRequest $req) 创建用户自定义采样截图模板，数量上限：16。
 * @method Models\CreateScheduleResponse CreateSchedule(Models\CreateScheduleRequest $req) 对 COS 中指定 Bucket 的目录下上传的媒体文件，设置处理规则，包括：
1. 视频转码（带水印）；
2. 视频转动图；
3. 对视频按指定时间点截图；
4. 对视频采样截图；
5. 对视频截图雪碧图；
6. 对视频转自适应码流；
7. 智能内容审核（鉴黄、敏感信息检测）；
8. 智能内容分析（标签、分类、封面、按帧标签）；
9. 智能内容识别（人脸、文本全文、文本关键词、语音全文、语音关键词）。
10. 媒体质检（直播流格式诊断、音画内容检测（抖动、模糊、低光照、过曝光、黑边、白边、黑屏、白屏、花屏、噪点、马赛克、二维码等）、无参考打分）
11. 智能字幕（语音全文、语音热词、语音翻译）
12. 智能擦除（去水印、去字幕、隐私保护）；

注意：创建编排成功后是禁用状态，需要手动启用。
 * @method Models\CreateSmartEraseTemplateResponse CreateSmartEraseTemplate(Models\CreateSmartEraseTemplateRequest $req) 创建自定义智能擦除模板
 * @method Models\CreateSmartSubtitleTemplateResponse CreateSmartSubtitleTemplate(Models\CreateSmartSubtitleTemplateRequest $req) 创建自定义智能字幕模板
 * @method Models\CreateSnapshotByTimeOffsetTemplateResponse CreateSnapshotByTimeOffsetTemplate(Models\CreateSnapshotByTimeOffsetTemplateRequest $req) 创建用户自定义指定时间点截图模板，数量上限：16。
 * @method Models\CreateStreamLinkEventResponse CreateStreamLinkEvent(Models\CreateStreamLinkEventRequest $req) 创建媒体传输的事件Event。
 * @method Models\CreateStreamLinkFlowResponse CreateStreamLinkFlow(Models\CreateStreamLinkFlowRequest $req) 创建媒体传输的传输流配置。
 * @method Models\CreateStreamLinkInputResponse CreateStreamLinkInput(Models\CreateStreamLinkInputRequest $req) 创建媒体传输的输入配置。
 * @method Models\CreateStreamLinkOutputInfoResponse CreateStreamLinkOutputInfo(Models\CreateStreamLinkOutputInfoRequest $req) 创建媒体传输流的输出信息。
 * @method Models\CreateStreamLinkSecurityGroupResponse CreateStreamLinkSecurityGroup(Models\CreateStreamLinkSecurityGroupRequest $req) 创建安全组，数量限制5个。
 * @method Models\CreateStreamPackageLinearAssemblyChannelResponse CreateStreamPackageLinearAssemblyChannel(Models\CreateStreamPackageLinearAssemblyChannelRequest $req) 创建媒体包装频道。
 * @method Models\CreateStreamPackageLinearAssemblyProgramResponse CreateStreamPackageLinearAssemblyProgram(Models\CreateStreamPackageLinearAssemblyProgramRequest $req) 创建线性组装Program。
 * @method Models\CreateStreamPackageSSAIChannelResponse CreateStreamPackageSSAIChannel(Models\CreateStreamPackageSSAIChannelRequest $req) 创建SSAI广告插入配置。
 * @method Models\CreateStreamPackageSourceResponse CreateStreamPackageSource(Models\CreateStreamPackageSourceRequest $req) 创建媒体包装频道。
 * @method Models\CreateStreamPackageSourceLocationResponse CreateStreamPackageSourceLocation(Models\CreateStreamPackageSourceLocationRequest $req) 创建媒体包装频道。
 * @method Models\CreateSubtitleEmbedTemplateResponse CreateSubtitleEmbedTemplate(Models\CreateSubtitleEmbedTemplateRequest $req) 创建自定义字幕压制模板
 * @method Models\CreateTranscodeTemplateResponse CreateTranscodeTemplate(Models\CreateTranscodeTemplateRequest $req) 创建用户自定义转码模板，数量上限：1000
 * @method Models\CreateVideoDatabaseEntryTaskResponse CreateVideoDatabaseEntryTask(Models\CreateVideoDatabaseEntryTaskRequest $req) 对URL链接或COS中的视频发起入库任务。
可选在任务完成后向回调方发送任务完成状态信息。
 * @method Models\CreateVideoRedrawTaskResponse CreateVideoRedrawTask(Models\CreateVideoRedrawTaskRequest $req) 创建AIGC转绘任务
 * @method Models\CreateVideoSearchTaskResponse CreateVideoSearchTask(Models\CreateVideoSearchTaskRequest $req) 使用检索值检索库中最接近检索值的若干视频。
 * @method Models\CreateWatermarkTemplateResponse CreateWatermarkTemplate(Models\CreateWatermarkTemplateRequest $req) 创建用户自定义水印模板，数量上限：1000。
 * @method Models\CreateWordSamplesResponse CreateWordSamples(Models\CreateWordSamplesRequest $req) 该接口用于批量创建关键词样本，样本用于通过OCR、ASR技术，进行不适宜内容识别、内容识别等视频处理。
 * @method Models\CreateWorkflowResponse CreateWorkflow(Models\CreateWorkflowRequest $req) 对 COS 中指定 Bucket 的目录下上传的媒体文件，设置处理规则，包括：
1. 视频转码（带水印）；
2. 视频转动图；
3. 对视频按指定时间点截图；
4. 对视频采样截图；
5. 对视频截图雪碧图；
6. 对视频转自适应码流；
7. 智能内容审核（鉴黄、敏感信息检测）；
8. 智能内容分析（标签、分类、封面、按帧标签）；
9. 智能内容识别（人脸、文本全文、文本关键词、语音全文、语音关键词）。

注意：创建工作流成功后是禁用状态，需要手动启用。
 * @method Models\DeleteAIAnalysisTemplateResponse DeleteAIAnalysisTemplate(Models\DeleteAIAnalysisTemplateRequest $req) 删除用户自定义内容分析模板。

注意：模板 ID 为 10000 以下的为系统预置模板，不允许删除。
 * @method Models\DeleteAIRecognitionTemplateResponse DeleteAIRecognitionTemplate(Models\DeleteAIRecognitionTemplateRequest $req) 删除用户自定义内容识别模板。
 * @method Models\DeleteAdaptiveDynamicStreamingTemplateResponse DeleteAdaptiveDynamicStreamingTemplate(Models\DeleteAdaptiveDynamicStreamingTemplateRequest $req) 删除转自适应码流模板
 * @method Models\DeleteAnimatedGraphicsTemplateResponse DeleteAnimatedGraphicsTemplate(Models\DeleteAnimatedGraphicsTemplateRequest $req) 删除用户自定义转动图模板。
 * @method Models\DeleteAsrHotwordsResponse DeleteAsrHotwords(Models\DeleteAsrHotwordsRequest $req) 删除智能字幕热词库
 * @method Models\DeleteBlindWatermarkTemplateResponse DeleteBlindWatermarkTemplate(Models\DeleteBlindWatermarkTemplateRequest $req) 删除用户自定义数字水印模板。
 * @method Models\DeleteContentReviewTemplateResponse DeleteContentReviewTemplate(Models\DeleteContentReviewTemplateRequest $req) 删除用户自定义内容审核模板。
 * @method Models\DeleteImageSpriteTemplateResponse DeleteImageSpriteTemplate(Models\DeleteImageSpriteTemplateRequest $req) 删除雪碧图模板。
 * @method Models\DeleteLiveRecordTemplateResponse DeleteLiveRecordTemplate(Models\DeleteLiveRecordTemplateRequest $req) 删除直播录制模板
 * @method Models\DeletePersonSampleResponse DeletePersonSample(Models\DeletePersonSampleRequest $req) 该接口用于根据素材 ID，删除素材样本。
 * @method Models\DeleteProcessImageTemplateResponse DeleteProcessImageTemplate(Models\DeleteProcessImageTemplateRequest $req) 删除图片处理模板
 * @method Models\DeleteProjectResponse DeleteProject(Models\DeleteProjectRequest $req) 剧集项目删除接口
 * @method Models\DeleteQualityControlTemplateResponse DeleteQualityControlTemplate(Models\DeleteQualityControlTemplateRequest $req) 删除媒体质检模板
 * @method Models\DeleteSampleSnapshotTemplateResponse DeleteSampleSnapshotTemplate(Models\DeleteSampleSnapshotTemplateRequest $req) 删除用户自定义采样截图模板。
 * @method Models\DeleteScheduleResponse DeleteSchedule(Models\DeleteScheduleRequest $req) 删除编排
 * @method Models\DeleteSmartEraseTemplateResponse DeleteSmartEraseTemplate(Models\DeleteSmartEraseTemplateRequest $req) 删除用户自定义智能擦除模板。
 * @method Models\DeleteSmartSubtitleTemplateResponse DeleteSmartSubtitleTemplate(Models\DeleteSmartSubtitleTemplateRequest $req) 删除用户自定义智能字幕模板。
 * @method Models\DeleteSnapshotByTimeOffsetTemplateResponse DeleteSnapshotByTimeOffsetTemplate(Models\DeleteSnapshotByTimeOffsetTemplateRequest $req) 删除用户自定义指定时间点截图模板。
 * @method Models\DeleteStreamLinkEventResponse DeleteStreamLinkEvent(Models\DeleteStreamLinkEventRequest $req) 删除媒体传输的事件配置。
 * @method Models\DeleteStreamLinkFlowResponse DeleteStreamLinkFlow(Models\DeleteStreamLinkFlowRequest $req) 删除媒体传输的传输流配置。
 * @method Models\DeleteStreamLinkOutputResponse DeleteStreamLinkOutput(Models\DeleteStreamLinkOutputRequest $req) 删除媒体传输流的输出配置。
 * @method Models\DeleteStreamLinkSecurityGroupResponse DeleteStreamLinkSecurityGroup(Models\DeleteStreamLinkSecurityGroupRequest $req) 删除安全组。
 * @method Models\DeleteStreamPackageLinearAssemblyChannelResponse DeleteStreamPackageLinearAssemblyChannel(Models\DeleteStreamPackageLinearAssemblyChannelRequest $req) 删除媒体包装Channel。
 * @method Models\DeleteStreamPackageLinearAssemblyChannelsResponse DeleteStreamPackageLinearAssemblyChannels(Models\DeleteStreamPackageLinearAssemblyChannelsRequest $req) 批量删除媒体包装Channel。
 * @method Models\DeleteStreamPackageLinearAssemblyProgramResponse DeleteStreamPackageLinearAssemblyProgram(Models\DeleteStreamPackageLinearAssemblyProgramRequest $req) 删除线性组装Program。
 * @method Models\DeleteStreamPackageLinearAssemblyProgramsResponse DeleteStreamPackageLinearAssemblyPrograms(Models\DeleteStreamPackageLinearAssemblyProgramsRequest $req) 批量删除线性组装Program。
 * @method Models\DeleteStreamPackageLinearAssemblyProgramsByChannelResponse DeleteStreamPackageLinearAssemblyProgramsByChannel(Models\DeleteStreamPackageLinearAssemblyProgramsByChannelRequest $req) 批量删除同一Channel下的ID
 * @method Models\DeleteStreamPackageSSAIChannelResponse DeleteStreamPackageSSAIChannel(Models\DeleteStreamPackageSSAIChannelRequest $req) 删除广告插入配置。
 * @method Models\DeleteStreamPackageSourceResponse DeleteStreamPackageSource(Models\DeleteStreamPackageSourceRequest $req) 批量删除媒体包装Source。
 * @method Models\DeleteStreamPackageSourceLocationResponse DeleteStreamPackageSourceLocation(Models\DeleteStreamPackageSourceLocationRequest $req) 删除媒体包装SourceLocation。
 * @method Models\DeleteSubtitleEmbedTemplateResponse DeleteSubtitleEmbedTemplate(Models\DeleteSubtitleEmbedTemplateRequest $req) 删除用户自定义字幕压制模板。
 * @method Models\DeleteTranscodeTemplateResponse DeleteTranscodeTemplate(Models\DeleteTranscodeTemplateRequest $req) 删除用户自定义转码模板。
 * @method Models\DeleteVoiceResponse DeleteVoice(Models\DeleteVoiceRequest $req) 删除音色（通过音色克隆或设计创建的）。
 * @method Models\DeleteWatermarkTemplateResponse DeleteWatermarkTemplate(Models\DeleteWatermarkTemplateRequest $req) 删除用户自定义水印模板。
 * @method Models\DeleteWordSamplesResponse DeleteWordSamples(Models\DeleteWordSamplesRequest $req) 该接口用于批量删除关键词样本。
 * @method Models\DeleteWorkflowResponse DeleteWorkflow(Models\DeleteWorkflowRequest $req) 删除工作流。对于已启用的工作流，需要禁用后才能删除。
 * @method Models\DescribeAIAnalysisTemplatesResponse DescribeAIAnalysisTemplates(Models\DescribeAIAnalysisTemplatesRequest $req) 根据内容分析模板唯一标识，获取内容分析模板详情列表。返回结果包含符合条件的所有用户自定义内容分析模板及系统预置视频内容分析模板
 * @method Models\DescribeAIRecognitionTemplatesResponse DescribeAIRecognitionTemplates(Models\DescribeAIRecognitionTemplatesRequest $req) 根据内容识别模板唯一标识，获取内容识别模板详情列表。返回结果包含符合条件的所有用户自定义内容识别模板及系统预置视频内容识别模板
 * @method Models\DescribeAdaptiveDynamicStreamingTemplatesResponse DescribeAdaptiveDynamicStreamingTemplates(Models\DescribeAdaptiveDynamicStreamingTemplatesRequest $req) 查询转自适应码流模板，支持根据条件，分页查询。
 * @method Models\DescribeAgentRecordTaskResponse DescribeAgentRecordTask(Models\DescribeAgentRecordTaskRequest $req) 调用该接口，用于查询Agent录制任务的进度以及获取生成结果。
 * @method Models\DescribeAgentWhiteModelTaskResponse DescribeAgentWhiteModelTask(Models\DescribeAgentWhiteModelTaskRequest $req) 调用该接口，用于查询Agent录制任务的进度以及获取生成结果。
 * @method Models\DescribeAigcAudioTaskResponse DescribeAigcAudioTask(Models\DescribeAigcAudioTaskRequest $req) 调用该接口，用于查询AIGC生视频任务的进度以及获取生成结果。
 * @method Models\DescribeAigcImageTaskResponse DescribeAigcImageTask(Models\DescribeAigcImageTaskRequest $req) 调用该接口，查询AIGC生图片任务进度以及获取生成结果。
 * @method Models\DescribeAigcTaskListResponse DescribeAigcTaskList(Models\DescribeAigcTaskListRequest $req) 查询AIGC任务列表详细信息
 * @method Models\DescribeAigcTaskStatusResponse DescribeAigcTaskStatus(Models\DescribeAigcTaskStatusRequest $req) 查询AIGC场景任务接口
 * @method Models\DescribeAigcVideoTaskResponse DescribeAigcVideoTask(Models\DescribeAigcVideoTaskRequest $req) 调用该接口，用于查询AIGC生视频任务的进度以及获取生成结果。
 * @method Models\DescribeAnimatedGraphicsTemplatesResponse DescribeAnimatedGraphicsTemplates(Models\DescribeAnimatedGraphicsTemplatesRequest $req) 查询转动图模板列表，支持根据条件，分页查询。
 * @method Models\DescribeAsrHotwordsResponse DescribeAsrHotwords(Models\DescribeAsrHotwordsRequest $req) 查询智能字幕热词库
 * @method Models\DescribeAsrHotwordsListResponse DescribeAsrHotwordsList(Models\DescribeAsrHotwordsListRequest $req) 获取热词库列表
 * @method Models\DescribeBatchTaskDetailResponse DescribeBatchTaskDetail(Models\DescribeBatchTaskDetailRequest $req) 通过任务 ID 查询任务的执行状态和结果的详细信息（最多可以查询7天之内提交的任务）。
 * @method Models\DescribeBlindWatermarkTemplatesResponse DescribeBlindWatermarkTemplates(Models\DescribeBlindWatermarkTemplatesRequest $req) 查询用户自定义数字水印模板，支持根据条件，分页查询。
 * @method Models\DescribeCloneViralTaskResponse DescribeCloneViralTask(Models\DescribeCloneViralTaskRequest $req) 查询爆款复刻任务结果
 * @method Models\DescribeContentReviewTemplatesResponse DescribeContentReviewTemplates(Models\DescribeContentReviewTemplatesRequest $req) 根据智能审核模板唯一标识，获取智能审核模板详情列表。返回结果包含符合条件的所有用户自定义模板及系统预置智能审核模板。
 * @method Models\DescribeDesignTaskResponse DescribeDesignTask(Models\DescribeDesignTaskRequest $req) 查询音色设计任务（异步）结果
 * @method Models\DescribeGroupAttachFlowsByIdResponse DescribeGroupAttachFlowsById(Models\DescribeGroupAttachFlowsByIdRequest $req) 根据安全组反差关联的Flow信息。
 * @method Models\DescribeImageSpriteTemplatesResponse DescribeImageSpriteTemplates(Models\DescribeImageSpriteTemplatesRequest $req) 查询雪碧图模板，支持根据条件，分页查询。
 * @method Models\DescribeImageTaskDetailResponse DescribeImageTaskDetail(Models\DescribeImageTaskDetailRequest $req) 通过任务 ID 查询任务的执行状态和结果的详细信息（最多可以查询7天之内提交的任务）。
 * @method Models\DescribeImageTasksResponse DescribeImageTasks(Models\DescribeImageTasksRequest $req) 图片处理任务查询接口。
 * @method Models\DescribeLiveRecordTemplatesResponse DescribeLiveRecordTemplates(Models\DescribeLiveRecordTemplatesRequest $req) 获取直播录制模板
 * @method Models\DescribeMDPMPSUserInfoResponse DescribeMDPMPSUserInfo(Models\DescribeMDPMPSUserInfoRequest $req) 查询用户开通mps信息，是否开通/授权。
 * @method Models\DescribeMediaMetaDataResponse DescribeMediaMetaData(Models\DescribeMediaMetaDataRequest $req) 获取媒体的元信息，包括视频画面宽、高、编码格式、时长、帧率等。
 * @method Models\DescribeModelChatTaskResponse DescribeModelChatTask(Models\DescribeModelChatTaskRequest $req) 按 TaskId 查询多模态理解任务结果
 * @method Models\DescribePersonSamplesResponse DescribePersonSamples(Models\DescribePersonSamplesRequest $req) 该接口用于查询素材样本信息，支持根据素材 ID、名称、标签，分页查询。
 * @method Models\DescribeProcessImageTemplatesResponse DescribeProcessImageTemplates(Models\DescribeProcessImageTemplatesRequest $req) 查询图片处理模板列表。
 * @method Models\DescribeQualityControlTemplatesResponse DescribeQualityControlTemplates(Models\DescribeQualityControlTemplatesRequest $req) 查询用户自定义媒体质检模板，支持根据条件，分页查询。
 * @method Models\DescribeSSAIActivateStateResponse DescribeSSAIActivateState(Models\DescribeSSAIActivateStateRequest $req) 查询SSAI开通状态
 * @method Models\DescribeSampleSnapshotTemplatesResponse DescribeSampleSnapshotTemplates(Models\DescribeSampleSnapshotTemplatesRequest $req) 查询采样截图模板，支持根据条件，分页查询。
 * @method Models\DescribeSchedulesResponse DescribeSchedules(Models\DescribeSchedulesRequest $req) 查询编排。
 * @method Models\DescribeSmartEraseTemplatesResponse DescribeSmartEraseTemplates(Models\DescribeSmartEraseTemplatesRequest $req) 根据智能擦除模板唯一标识，获取智能擦除模板详情列表。返回结果包含符合条件的所有用户自定义智能擦除模板及系统预置智能擦除模板
 * @method Models\DescribeSmartSubtitleTemplatesResponse DescribeSmartSubtitleTemplates(Models\DescribeSmartSubtitleTemplatesRequest $req) 根据智能字幕 模板唯一标识，获取智能字幕模板详情列表。返回结果包含符合条件的所有用户自定义智能字幕模板及系统预置智能字幕模板
 * @method Models\DescribeSnapshotByTimeOffsetTemplatesResponse DescribeSnapshotByTimeOffsetTemplates(Models\DescribeSnapshotByTimeOffsetTemplatesRequest $req) 查询指定时间点截图模板，支持根据条件，分页查询。
 * @method Models\DescribeStreamLinkActivateStateResponse DescribeStreamLinkActivateState(Models\DescribeStreamLinkActivateStateRequest $req) 查询媒体传输开通状态。
 * @method Models\DescribeStreamLinkEventResponse DescribeStreamLinkEvent(Models\DescribeStreamLinkEventRequest $req) 查询媒体传输事件的配置信息。
 * @method Models\DescribeStreamLinkEventAttachedFlowsResponse DescribeStreamLinkEventAttachedFlows(Models\DescribeStreamLinkEventAttachedFlowsRequest $req) 查询媒体传输事件关联的所有媒体输入流的配置信息。
 * @method Models\DescribeStreamLinkEventsResponse DescribeStreamLinkEvents(Models\DescribeStreamLinkEventsRequest $req) 批量查询媒体传输事件的配置信息。
 * @method Models\DescribeStreamLinkFlowResponse DescribeStreamLinkFlow(Models\DescribeStreamLinkFlowRequest $req) 查询媒体输入流的配置信息。
 * @method Models\DescribeStreamLinkFlowLogsResponse DescribeStreamLinkFlowLogs(Models\DescribeStreamLinkFlowLogsRequest $req) 查询媒体传输流的日志信息。
 * @method Models\DescribeStreamLinkFlowMediaStatisticsResponse DescribeStreamLinkFlowMediaStatistics(Models\DescribeStreamLinkFlowMediaStatisticsRequest $req) 查询媒体传输流的媒体质量数据。
 * @method Models\DescribeStreamLinkFlowRealtimeStatusResponse DescribeStreamLinkFlowRealtimeStatus(Models\DescribeStreamLinkFlowRealtimeStatusRequest $req) 实时查询流的当前状态
 * @method Models\DescribeStreamLinkFlowSRTStatisticsResponse DescribeStreamLinkFlowSRTStatistics(Models\DescribeStreamLinkFlowSRTStatisticsRequest $req) 查询媒体传输流的SRT质量数据。
 * @method Models\DescribeStreamLinkFlowStatisticsResponse DescribeStreamLinkFlowStatistics(Models\DescribeStreamLinkFlowStatisticsRequest $req) 查询媒体传输流的媒体质量数据。
 * @method Models\DescribeStreamLinkFlowsResponse DescribeStreamLinkFlows(Models\DescribeStreamLinkFlowsRequest $req) 批量查询媒体输入流的配置信息。
 * @method Models\DescribeStreamLinkRegionsResponse DescribeStreamLinkRegions(Models\DescribeStreamLinkRegionsRequest $req) 查询媒体传输所有地区。
 * @method Models\DescribeStreamLinkSecurityGroupsResponse DescribeStreamLinkSecurityGroups(Models\DescribeStreamLinkSecurityGroupsRequest $req) 批量查询安全组信息。
 * @method Models\DescribeStreamPackageActivateStateResponse DescribeStreamPackageActivateState(Models\DescribeStreamPackageActivateStateRequest $req) 查询媒体封装用户开通情况。
 * @method Models\DescribeStreamPackageLinearAssemblyChannelResponse DescribeStreamPackageLinearAssemblyChannel(Models\DescribeStreamPackageLinearAssemblyChannelRequest $req) 查询媒体包装线性组装频道信息。
 * @method Models\DescribeStreamPackageLinearAssemblyChannelAlertsResponse DescribeStreamPackageLinearAssemblyChannelAlerts(Models\DescribeStreamPackageLinearAssemblyChannelAlertsRequest $req) 查询线性组装频道告警信息。
 * @method Models\DescribeStreamPackageLinearAssemblyChannelsResponse DescribeStreamPackageLinearAssemblyChannels(Models\DescribeStreamPackageLinearAssemblyChannelsRequest $req) 查询线性组装频道信息列表。
 * @method Models\DescribeStreamPackageLinearAssemblyProgramResponse DescribeStreamPackageLinearAssemblyProgram(Models\DescribeStreamPackageLinearAssemblyProgramRequest $req) 查询媒体包装Program信息。
 * @method Models\DescribeStreamPackageLinearAssemblyProgramSchedulesResponse DescribeStreamPackageLinearAssemblyProgramSchedules(Models\DescribeStreamPackageLinearAssemblyProgramSchedulesRequest $req) 查询Programe信息列表。
 * @method Models\DescribeStreamPackageLinearAssemblyProgramsResponse DescribeStreamPackageLinearAssemblyPrograms(Models\DescribeStreamPackageLinearAssemblyProgramsRequest $req) 查询Programe信息列表。
 * @method Models\DescribeStreamPackageLinearAssemblyUsageResponse DescribeStreamPackageLinearAssemblyUsage(Models\DescribeStreamPackageLinearAssemblyUsageRequest $req) 频道线性组装用量查询
 * @method Models\DescribeStreamPackageSSAIChannelResponse DescribeStreamPackageSSAIChannel(Models\DescribeStreamPackageSSAIChannelRequest $req) 查询广告插入配置。
 * @method Models\DescribeStreamPackageSSAIChannelsResponse DescribeStreamPackageSSAIChannels(Models\DescribeStreamPackageSSAIChannelsRequest $req) 批量查询广告插入配置。
 * @method Models\DescribeStreamPackageSSAIUsageResponse DescribeStreamPackageSSAIUsage(Models\DescribeStreamPackageSSAIUsageRequest $req) SSAI广告替换用量查询
 * @method Models\DescribeStreamPackageSourceResponse DescribeStreamPackageSource(Models\DescribeStreamPackageSourceRequest $req) 查询媒体包装Source信息。
 * @method Models\DescribeStreamPackageSourceAlertsResponse DescribeStreamPackageSourceAlerts(Models\DescribeStreamPackageSourceAlertsRequest $req) 查询线性组装Source告警信息。
 * @method Models\DescribeStreamPackageSourceLocationResponse DescribeStreamPackageSourceLocation(Models\DescribeStreamPackageSourceLocationRequest $req) 查询媒体包装SourceLocation信息。
 * @method Models\DescribeStreamPackageSourceLocationsResponse DescribeStreamPackageSourceLocations(Models\DescribeStreamPackageSourceLocationsRequest $req) 查询SourceLocation信息列表。
 * @method Models\DescribeStreamPackageSourcesResponse DescribeStreamPackageSources(Models\DescribeStreamPackageSourcesRequest $req) 查询Source信息列表。
 * @method Models\DescribeSubtitleEmbedTemplatesResponse DescribeSubtitleEmbedTemplates(Models\DescribeSubtitleEmbedTemplatesRequest $req) 根据字幕压制模板唯一标识，获取字幕压制模板详情列表。返回结果包含符合条件的所有用户自定义字幕压制模板及系统预置字幕压制模板
 * @method Models\DescribeTaskDetailResponse DescribeTaskDetail(Models\DescribeTaskDetailRequest $req) 通过任务 ID 查询任务的执行状态和结果的详细信息（最多可以查询7天之内提交的任务）。
 * @method Models\DescribeTasksResponse DescribeTasks(Models\DescribeTasksRequest $req) * 该接口用于查询任务列表；
* 当列表数据比较多时，单次接口调用无法拉取整个列表，可通过 ScrollToken 参数，分批拉取；
* 只能查询到最近七天（168小时）内的任务。
 * @method Models\DescribeTextToSpeechAsyncTaskResponse DescribeTextToSpeechAsyncTask(Models\DescribeTextToSpeechAsyncTaskRequest $req) 查询异步语音合成任务结果
 * @method Models\DescribeTranscodeTemplatesResponse DescribeTranscodeTemplates(Models\DescribeTranscodeTemplatesRequest $req) 根据转码模板唯一标识，获取转码模板详情列表。返回结果包含符合条件的所有用户自定义模板及[系统预置转码模板](https://cloud.tencent.com/document/product/266/33476#.E9.A2.84.E7.BD.AE.E8.BD.AC.E7.A0.81.E6.A8.A1.E6.9D.BF)。
 * @method Models\DescribeUsageDataResponse DescribeUsageData(Models\DescribeUsageDataRequest $req) 该接口返回查询时间范围内每天使用的媒体处理用量信息。
   1. 可以查询最近365天内的媒体处理统计数据。
   2. 查询时间跨度不超过90天。
 * @method Models\DescribeVideoDatabaseEntryTaskDetailResponse DescribeVideoDatabaseEntryTaskDetail(Models\DescribeVideoDatabaseEntryTaskDetailRequest $req) 根据任务ID查询视频入库任务的状态。
 * @method Models\DescribeVideoSearchTaskDetailResponse DescribeVideoSearchTaskDetail(Models\DescribeVideoSearchTaskDetailRequest $req) 根据任务ID查询视频检索任务的状态。
 * @method Models\DescribeVoicesResponse DescribeVoices(Models\DescribeVoicesRequest $req) 同步接口。查询可用音色，支持通过类型、标签、语言等条件检索音色
 * @method Models\DescribeWatermarkTemplatesResponse DescribeWatermarkTemplates(Models\DescribeWatermarkTemplatesRequest $req) 查询用户自定义水印模板，支持根据条件，分页查询。
 * @method Models\DescribeWordSamplesResponse DescribeWordSamples(Models\DescribeWordSamplesRequest $req) 该接口用于根据应用场景、关键词、标签，分页查询关键词样本信息。
 * @method Models\DescribeWorkflowsResponse DescribeWorkflows(Models\DescribeWorkflowsRequest $req) 根据工作流 ID，获取工作流详情列表。
 * @method Models\DesignVoiceAsyncResponse DesignVoiceAsync(Models\DesignVoiceAsyncRequest $req) 音色设计，根据prompt生成音色ID。克隆/设计音色数量上限默认100
 * @method Models\DetectVideoSubtitleAreaResponse DetectVideoSubtitleArea(Models\DetectVideoSubtitleAreaRequest $req) 快速探测视频文件的硬字幕区域
 * @method Models\DetectVideoWatermarkResponse DetectVideoWatermark(Models\DetectVideoWatermarkRequest $req) 快速探测视频文件是否包含水印
 * @method Models\DisableScheduleResponse DisableSchedule(Models\DisableScheduleRequest $req) 禁用自动化触发编排任务。
 * @method Models\DisableWorkflowResponse DisableWorkflow(Models\DisableWorkflowRequest $req) 禁用工作流。
 * @method Models\DisassociateSecurityGroupResponse DisassociateSecurityGroup(Models\DisassociateSecurityGroupRequest $req) 批量解绑安全组下面关联的输入输出。
 * @method Models\EditMediaResponse EditMedia(Models\EditMediaRequest $req) 对视频进行编辑，生成一个新的视频。编辑的功能包括：
 

一、**剪辑任务**：简单的视频剪辑，如剪辑、拼接等
1. 对一个文件进行剪辑，生成一个新的视频；
2. 对多个文件进行拼接，生成一个新的视频；
3. 对多个文件进行剪辑，然后再拼接，生成一个新的视频。

二、**合成任务**：通过接口描述信息，合成一个新的视频。
1. 多轨道（视频、音频、字幕）、多类型元素（视频、图片、音频、文字、空）
2. 图像级别：贴图、缩放、任意角度旋转、镜像等
3. 音频级别：音量控制、淡入淡出、混音等
4. 视频级别：转场、倍数播放、拼接、剪切、字幕、画中画、音画分离、出入场动效等
 * @method Models\EmbeddingDataResponse EmbeddingData(Models\EmbeddingDataRequest $req) 模型embedding 接口
 * @method Models\EnableScheduleResponse EnableSchedule(Models\EnableScheduleRequest $req) 启用自动化触发编排任务。
 * @method Models\EnableWorkflowResponse EnableWorkflow(Models\EnableWorkflowRequest $req) 启用工作流。
 * @method Models\ExecuteFunctionResponse ExecuteFunction(Models\ExecuteFunctionRequest $req) 本接口仅用于定制开发的特殊场景，除非云媒体处理客服人员主动告知您需要使用本接口，其它情况请勿调用。
 * @method Models\ExtractBlindWatermarkResponse ExtractBlindWatermark(Models\ExtractBlindWatermarkRequest $req) 用于发起提取视频数字水印任务，提取结果可以通过DescribeTaskDetail查询。
 * @method Models\ManageTaskResponse ManageTask(Models\ManageTaskRequest $req) 对已发起的任务进行管理。
 * @method Models\ModifyAIAnalysisTemplateResponse ModifyAIAnalysisTemplate(Models\ModifyAIAnalysisTemplateRequest $req) 修改用户自定义内容分析模板。

注意：模板 ID 10000 以下的为系统预置模板，不允许修改。
 * @method Models\ModifyAIRecognitionTemplateResponse ModifyAIRecognitionTemplate(Models\ModifyAIRecognitionTemplateRequest $req) 修改用户自定义内容识别模板。
 * @method Models\ModifyAdaptiveDynamicStreamingTemplateResponse ModifyAdaptiveDynamicStreamingTemplate(Models\ModifyAdaptiveDynamicStreamingTemplateRequest $req) 修改转自适应码流模板
 * @method Models\ModifyAnimatedGraphicsTemplateResponse ModifyAnimatedGraphicsTemplate(Models\ModifyAnimatedGraphicsTemplateRequest $req) 修改用户自定义转动图模板。
 * @method Models\ModifyAsrHotwordsResponse ModifyAsrHotwords(Models\ModifyAsrHotwordsRequest $req) 智能字幕更新热词库接口
 * @method Models\ModifyBlindWatermarkTemplateResponse ModifyBlindWatermarkTemplate(Models\ModifyBlindWatermarkTemplateRequest $req) 修改用户自定义数字水印模板，数字水印类型不允许修改。
 * @method Models\ModifyContentReviewTemplateResponse ModifyContentReviewTemplate(Models\ModifyContentReviewTemplateRequest $req) 修改用户自定义内容审核模板。
 * @method Models\ModifyDocToVideoTaskStatusResponse ModifyDocToVideoTaskStatus(Models\ModifyDocToVideoTaskStatusRequest $req) 修改 AIGC 文档生视频任务状态。

包含 confirm（确认当前阶段）和 regenerate（重新生成当前阶段）两种动作含义。
 * @method Models\ModifyImageSpriteTemplateResponse ModifyImageSpriteTemplate(Models\ModifyImageSpriteTemplateRequest $req) 修改用户自定义雪碧图模板。
 * @method Models\ModifyLiveRecordTemplateResponse ModifyLiveRecordTemplate(Models\ModifyLiveRecordTemplateRequest $req) 修改直播录制模板
 * @method Models\ModifyPersonSampleResponse ModifyPersonSample(Models\ModifyPersonSampleRequest $req) 该接口用于根据素材 ID，修改素材样本信息，包括名称、描述的修改，以及五官、标签的添加、删除、重置操作。五官删除操作需保证至少剩余 1 张图片，否则，请使用重置操作。
 * @method Models\ModifyProcessImageTemplateResponse ModifyProcessImageTemplate(Models\ModifyProcessImageTemplateRequest $req) 修改图片处理模板。
 * @method Models\ModifyQualityControlTemplateResponse ModifyQualityControlTemplate(Models\ModifyQualityControlTemplateRequest $req) 修改媒体质检模板。
 * @method Models\ModifySampleSnapshotTemplateResponse ModifySampleSnapshotTemplate(Models\ModifySampleSnapshotTemplateRequest $req) 修改用户自定义采样截图模板。
 * @method Models\ModifyScheduleResponse ModifySchedule(Models\ModifyScheduleRequest $req) 修改编排
 * @method Models\ModifySmartEraseTemplateResponse ModifySmartEraseTemplate(Models\ModifySmartEraseTemplateRequest $req) 修改用户自定义智能擦除模板。
 * @method Models\ModifySmartSubtitleTemplateResponse ModifySmartSubtitleTemplate(Models\ModifySmartSubtitleTemplateRequest $req) 修改用户自定义智能字幕模板。
 * @method Models\ModifySnapshotByTimeOffsetTemplateResponse ModifySnapshotByTimeOffsetTemplate(Models\ModifySnapshotByTimeOffsetTemplateRequest $req) 修改用户自定义指定时间点截图模板。
 * @method Models\ModifyStreamLinkEventResponse ModifyStreamLinkEvent(Models\ModifyStreamLinkEventRequest $req) 修改媒体传输的事件配置信息。
 * @method Models\ModifyStreamLinkFlowResponse ModifyStreamLinkFlow(Models\ModifyStreamLinkFlowRequest $req) 修改媒体传输的传输流配置信息。
 * @method Models\ModifyStreamLinkInputResponse ModifyStreamLinkInput(Models\ModifyStreamLinkInputRequest $req) 修改媒体传输流的输入信息。
 * @method Models\ModifyStreamLinkOutputInfoResponse ModifyStreamLinkOutputInfo(Models\ModifyStreamLinkOutputInfoRequest $req) 修改媒体传输流的输出配置。
 * @method Models\ModifyStreamLinkSecurityGroupResponse ModifyStreamLinkSecurityGroup(Models\ModifyStreamLinkSecurityGroupRequest $req) 更新安全组。
 * @method Models\ModifyStreamPackageLinearAssemblyChannelResponse ModifyStreamPackageLinearAssemblyChannel(Models\ModifyStreamPackageLinearAssemblyChannelRequest $req) 修改媒体包装Source信息。
 * @method Models\ModifyStreamPackageLinearAssemblyProgramResponse ModifyStreamPackageLinearAssemblyProgram(Models\ModifyStreamPackageLinearAssemblyProgramRequest $req) 修改媒体包装Program信息。
 * @method Models\ModifyStreamPackageSSAIChannelResponse ModifyStreamPackageSSAIChannel(Models\ModifyStreamPackageSSAIChannelRequest $req) 修改广告插入配置。
 * @method Models\ModifyStreamPackageSourceResponse ModifyStreamPackageSource(Models\ModifyStreamPackageSourceRequest $req) 修改媒体包装Source信息。
 * @method Models\ModifyStreamPackageSourceLocationResponse ModifyStreamPackageSourceLocation(Models\ModifyStreamPackageSourceLocationRequest $req) 修改媒体包装SourceLocation信息。
 * @method Models\ModifySubtitleEmbedTemplateResponse ModifySubtitleEmbedTemplate(Models\ModifySubtitleEmbedTemplateRequest $req) 修改用户自定义字幕压制模板。
 * @method Models\ModifyTranscodeTemplateResponse ModifyTranscodeTemplate(Models\ModifyTranscodeTemplateRequest $req) 修改用户自定义转码模板信息。
 * @method Models\ModifyWatermarkTemplateResponse ModifyWatermarkTemplate(Models\ModifyWatermarkTemplateRequest $req) 修改用户自定义水印模板，水印类型不允许修改。
 * @method Models\ModifyWordSampleResponse ModifyWordSample(Models\ModifyWordSampleRequest $req) 该接口用于修改关键词的应用场景、标签，关键词本身不可修改，如需修改，可删除重建。
 * @method Models\ParseLiveStreamProcessNotificationResponse ParseLiveStreamProcessNotification(Models\ParseLiveStreamProcessNotificationRequest $req) 从 CMQ 获取到消息后，从消息的 msgBody 字段中解析出 MPS 直播流处理事件通知的内容。
该接口不用于发起网络调用，而是用来帮助生成各个语言平台的 SDK，您可以参考 SDK 中的解析实现事件通知的解析。
 * @method Models\ParseNotificationResponse ParseNotification(Models\ParseNotificationRequest $req) 从 CMQ 获取到消息后，从消息的 msgBody 字段中解析出 MPS 事件通知的内容。
该接口不用于发起网络调用，而是用来帮助生成各个语言平台的 SDK，您可以参考 SDK 中的解析函数，实现事件通知的解析。
 * @method Models\ProcessImageResponse ProcessImage(Models\ProcessImageRequest $req) 发起图片处理，功能包括：
1. 格式转换；
2. 图像增强；
3. 图像擦除;
4. 数字水印；
5. 美颜滤镜；
 * @method Models\ProcessLiveStreamResponse ProcessLiveStream(Models\ProcessLiveStreamRequest $req) 对直播流媒体发起处理任务，功能包括：

* 智能内容审核（画面鉴黄、敏感信息检测、声音鉴黄）；
* 智能内容识别（人脸、文本全文、文本关键词、语音全文、语音关键词、语音实时翻译、物体识别、游戏打点）。
* 智能内容分析（拆条，集锦）。
* 质检（直播流格式诊断、音画内容检测（抖动、模糊、低光照、过曝光、黑边、白边、黑屏、白屏、花屏、噪点、马赛克、二维码等）、无参考打分）。
* 录制

直播流处理事件通知支持HTTP回调，也支持实时写入用户指定的消息队列 CMQ 中，用户从消息队列 CMQ 中获取事件通知结果，同时处理过程中存在输出文件的，会写入用户指定的输出文件的目标存储中。
 * @method Models\ProcessMediaResponse ProcessMedia(Models\ProcessMediaRequest $req) 对 URL视频链接 或 COS 中的媒体文件发起处理任务，功能包括：
- 音视频转码（例如普通转码、极速高清转码、音视频增强、添加明水印、添加数字水印）；
- 音视频转自适应码流；
- 视频转动图；
- 对视频按指定时间点截图；
- 对视频采样截图；
- 对视频截图雪碧图；
- 媒体质检（例如媒体格式诊断、音画内容检测、无参考打分，其中音画内容检测主要针对抖动、模糊、低光照、过曝光、花屏、噪点、马赛克、二维码等问题）;
- 智能字幕（例如生成字幕并翻译）；
- 智能擦除（例如去水印、去字幕、隐私保护）；
- 智能内容审核（例如鉴黄、敏感信息检测）；
- 智能内容分析（例如标签、分类、封面、按帧标签、拆条、集锦、片头片尾、游戏打点）；
- 智能内容识别（例如人脸、文本全文、文本关键词、语音全文、语音关键词、语音翻译、物体识别）；
 * @method Models\QueryHunyuan3DTaskResponse QueryHunyuan3DTask(Models\QueryHunyuan3DTaskRequest $req) 查询混元 3D 任务结果。传入 SubmitHunyuan3DTask 返回的 TaskId 轮询任务状态：WAIT（排队或等待）、RUN（执行中）、DONE（成功，ResultFile3Ds 有值）、FAIL（失败，ErrorCode / ErrorMessage 有值）。任务执行失败走平铺 ErrorCode / ErrorMessage；接口调用本身的错误（如 TaskId 不存在）走 Response.Error 错误信封。
 * @method Models\QueryProjectResponse QueryProject(Models\QueryProjectRequest $req) 剧集项目查询
 * @method Models\RecognizeAudioResponse RecognizeAudio(Models\RecognizeAudioRequest $req) 同步接口，返回语音识别结果
 * @method Models\RecognizeMediaForZhiXueResponse RecognizeMediaForZhiXue(Models\RecognizeMediaForZhiXueRequest $req) 智能媒体识别，包含表情和动作识别。仅用于智学，其他调用无效。
 * @method Models\ResetWorkflowResponse ResetWorkflow(Models\ResetWorkflowRequest $req) 重新设置一个已经存在且处于禁用状态的工作流。
 * @method Models\StartStreamLinkFlowResponse StartStreamLinkFlow(Models\StartStreamLinkFlowRequest $req) 启动媒体传输流。
 * @method Models\StartStreamPackageLinearAssemblyChannelResponse StartStreamPackageLinearAssemblyChannel(Models\StartStreamPackageLinearAssemblyChannelRequest $req) 启动媒体包装频道。
 * @method Models\StopStreamLinkFlowResponse StopStreamLinkFlow(Models\StopStreamLinkFlowRequest $req) 停止媒体传输流。
 * @method Models\StopStreamPackageLinearAssemblyChannelResponse StopStreamPackageLinearAssemblyChannel(Models\StopStreamPackageLinearAssemblyChannelRequest $req) 停止线性组装频道。
 * @method Models\SubmitHunyuan3DTaskResponse SubmitHunyuan3DTask(Models\SubmitHunyuan3DTaskRequest $req) 提交混元 3D 任务。支持 ModelVersion=3.1 / 3.6 / 3.6-flash，并按输入维度（Prompt / ImageUrl / MultiViewImages）与 GenerateType 路由到 8 类下游模型。任务异步执行，成功后返回 TaskId，请调用 QueryHunyuan3DTask 轮询结果。参数合法性主要由下游模型校验，网关仅校验 GenerateType 枚举与请求格式；不适用的参数可能被忽略或导致下游返回错误。
 * @method Models\SyncDubbingResponse SyncDubbing(Models\SyncDubbingRequest $req) 同步接口，返回克隆音色ID或合成音频结果。克隆/设计音色数量上限默认100
 * @method Models\TextToSpeechResponse TextToSpeech(Models\TextToSpeechRequest $req) 同步语音合成，根据输入文本和指定音色生成语音
 * @method Models\TextToSpeechAsyncResponse TextToSpeechAsync(Models\TextToSpeechAsyncRequest $req) 异步语音合成接口，支持长文本转语音
 * @method Models\TextTranslationResponse TextTranslation(Models\TextTranslationRequest $req) 文本翻译，使用 翻译字幕（附加语种）计费项，按1100字符（按照 Unicode 码点数 统计，hello 算5个字符，你好 算2个字符）/分钟折算到时长计费
 * @method Models\UpdateProjectResponse UpdateProject(Models\UpdateProjectRequest $req) 剧集项目更新
 * @method Models\UpdateVoiceResponse UpdateVoice(Models\UpdateVoiceRequest $req) 更新音色信息
 * @method Models\WithdrawsWatermarkResponse WithdrawsWatermark(Models\WithdrawsWatermarkRequest $req) 提取视频中的盲水印。
 */

class MpsClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "mps.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "mps";

    /**
     * @var string
     */
    protected $version = "2019-06-12";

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
        $respClass = "TencentCloud"."\\".ucfirst("mps")."\\"."V20190612\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
