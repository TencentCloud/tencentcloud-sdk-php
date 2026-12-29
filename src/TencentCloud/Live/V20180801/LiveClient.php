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

namespace TencentCloud\Live\V20180801;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Live\V20180801\Models as Models;

/**
 * @method Models\AddCasterInputInfoResponse AddCasterInputInfo(Models\AddCasterInputInfoRequest $req) 该接口用来向导播台中添加一个输入源，该输入源可以是拉流地址、或是一个文件链接
 * @method Models\AddCasterLayoutInfoResponse AddCasterLayoutInfo(Models\AddCasterLayoutInfoRequest $req) 该接口用来增加导播台的布局参数。
 * @method Models\AddCasterMarkPicInfoResponse AddCasterMarkPicInfo(Models\AddCasterMarkPicInfoRequest $req) 该接口用来新增图片水印。
 * @method Models\AddCasterMarkWordInfoResponse AddCasterMarkWordInfo(Models\AddCasterMarkWordInfoRequest $req) 为导播台添加文本配置。
 * @method Models\AddCasterOutputInfoResponse AddCasterOutputInfo(Models\AddCasterOutputInfoRequest $req) 该接口用来新增导播台推流信息。导播台主监启动后，将会将主监画面推向该接口设置的地址。
 * @method Models\AddDelayLiveStreamResponse AddDelayLiveStream(Models\AddDelayLiveStreamRequest $req) 针对大型活动直播，通过对直播流设置延时来控制现场与观众播放画面的时间间隔，避免突发状况造成影响。

注意：如果在推流前设置延播，需要提前5分钟设置，目前该接口只支持流粒度。
 * @method Models\AddLiveDomainResponse AddLiveDomain(Models\AddLiveDomainRequest $req) 添加域名，一次只能提交一个域名。域名必须已备案。
 * @method Models\AddLiveWatermarkResponse AddLiveWatermark(Models\AddLiveWatermarkRequest $req) 添加水印，成功返回水印 ID 后，需要调用[CreateLiveWatermarkRule](/document/product/267/32629)接口将水印 ID 绑定到流使用。 水印数量上限 100，超过后需要先删除，再添加。
 * @method Models\AuthenticateDomainOwnerResponse AuthenticateDomainOwner(Models\AuthenticateDomainOwnerRequest $req) 验证用户是否拥有特定直播域名。
 * @method Models\CancelCommonMixStreamResponse CancelCommonMixStream(Models\CancelCommonMixStreamRequest $req) 该接口用来取消混流。用法与 mix_streamv2.cancel_mix_stream 基本一致。
 * @method Models\CloseSourceStreamResponse CloseSourceStream(Models\CloseSourceStreamRequest $req) 用于关闭回源客户源站功能
 * @method Models\CopyCasterResponse CopyCaster(Models\CopyCasterRequest $req) 该接口用来复制导播台配置
 * @method Models\CopyLiveAvatarRoomResponse CopyLiveAvatarRoom(Models\CopyLiveAvatarRoomRequest $req) 调用该接口，用于复制数字人直播间。
 * @method Models\CreateAuditImagesResponse CreateAuditImages(Models\CreateAuditImagesRequest $req) 直播审核图库添加图片，添加到预设库，图库不需要创建。
 * @method Models\CreateAuditKeywordLibResponse CreateAuditKeywordLib(Models\CreateAuditKeywordLibRequest $req) 创建关键词库，直播审核功能使用。
 * @method Models\CreateAuditKeywordsResponse CreateAuditKeywords(Models\CreateAuditKeywordsRequest $req) 创建关键词，并关联到关键词库。
 * @method Models\CreateAuditRuleResponse CreateAuditRule(Models\CreateAuditRuleRequest $req) 创建审核规则。
 * @method Models\CreateAuditTemplateResponse CreateAuditTemplate(Models\CreateAuditTemplateRequest $req) 创建单个审核模板。
 * @method Models\CreateAvatarEditingLiveResponse CreateAvatarEditingLive(Models\CreateAvatarEditingLiveRequest $req) 调用该接口，用于创建实时编辑。
 * @method Models\CreateAvatarRealtimeSessionResponse CreateAvatarRealtimeSession(Models\CreateAvatarRealtimeSessionRequest $req) 调用该接口，用于创建数字人直播间。
 * @method Models\CreateCasterResponse CreateCaster(Models\CreateCasterRequest $req) 该接口用来创建新的导播台
 * @method Models\CreateCasterInputPushUrlResponse CreateCasterInputPushUrl(Models\CreateCasterInputPushUrlRequest $req) 该接口用来生成导播台推流地址
 * @method Models\CreateCasterPgmResponse CreateCasterPgm(Models\CreateCasterPgmRequest $req) 该接口用来启动主监任务，并将获取主监画面的播放地址。
 * @method Models\CreateCasterPgmFromPvwResponse CreateCasterPgmFromPvw(Models\CreateCasterPgmFromPvwRequest $req) 该接口用来将预监画面的布局、水印、字幕等配置，复制到主监画面中。
该接口使用时，预监任务需处于运行状态。
 * @method Models\CreateCasterPvwResponse CreateCasterPvw(Models\CreateCasterPvwRequest $req) 该接口用来启动预监任务，并将获取预监画面的播放地址。
 * @method Models\CreateCommonMixStreamResponse CreateCommonMixStream(Models\CreateCommonMixStreamRequest $req) 该接口用来创建通用混流。用法与旧接口 mix_streamv2.start_mix_stream_advanced 基本一致。
注意：当前最多支持16路混流。
最佳实践：https://cloud.tencent.com/document/product/267/45566
 * @method Models\CreateCustomDictTemplateResponse CreateCustomDictTemplate(Models\CreateCustomDictTemplateRequest $req) 创建单个字幕模板。
 * @method Models\CreateLiveAvatarCloneFigureResponse CreateLiveAvatarCloneFigure(Models\CreateLiveAvatarCloneFigureRequest $req) 调用该接口，用于创建数字人直播间/AIGC直播间话术。
 * @method Models\CreateLiveAvatarRoomResponse CreateLiveAvatarRoom(Models\CreateLiveAvatarRoomRequest $req) 调用该接口，用于创建数字人直播间。
 * @method Models\CreateLiveAvatarScriptResponse CreateLiveAvatarScript(Models\CreateLiveAvatarScriptRequest $req) 调用该接口，用于创建数字人直播间/AIGC直播间话术。
 * @method Models\CreateLiveCallbackRuleResponse CreateLiveCallbackRule(Models\CreateLiveCallbackRuleRequest $req) 创建回调规则，需要先调用[CreateLiveCallbackTemplate](/document/product/267/32637)接口创建回调模板，将返回的模板id绑定到域名/路径进行使用。
<br>回调协议相关文档：[事件消息通知](/document/product/267/32744)。
 * @method Models\CreateLiveCallbackTemplateResponse CreateLiveCallbackTemplate(Models\CreateLiveCallbackTemplateRequest $req) 创建回调模板，数量上限：50，成功返回模板id后，需要调用[CreateLiveCallbackRule](/document/product/267/32638)接口将模板 ID 绑定到域名/路径使用。
<br>回调协议相关文档：[事件消息通知](/document/product/267/32744)。
注意：至少填写一个回调 URL。
 * @method Models\CreateLiveCloudEffectResponse CreateLiveCloudEffect(Models\CreateLiveCloudEffectRequest $req) 使用该接口生成云端特效。特效可用于叠加到直播流上，供播放端观看。
注意：云端特效生成需要一定时间，调用生成接口后，可通过查询接口，获取是否特效已生成。
 * @method Models\CreateLivePadRuleResponse CreateLivePadRule(Models\CreateLivePadRuleRequest $req) 创建直播垫片规则。
 * @method Models\CreateLivePadTemplateResponse CreateLivePadTemplate(Models\CreateLivePadTemplateRequest $req) 创建直播垫片模板。
 * @method Models\CreateLivePullStreamTaskResponse CreateLivePullStreamTask(Models\CreateLivePullStreamTaskRequest $req) 创建直播拉流任务。支持将外部已有的点播文件，或者直播源拉取过来转推到指定的目标地址。
注意：
1. 默认支持任务数上限200个，如有特殊需求，可通过提单到售后进行评估增加上限。
2. 源流视频编码目前只支持: H264, H265。其他编码格式建议先进行转码处理。
3. 源流音频编码目前只支持: AAC。其他编码格式建议先进行转码处理。
4. 可在控制台开启过期自动清理，避免过期任务占用任务数额度。
5. 拉流转推功能为计费增值服务，计费规则详情可参见[计费文档](https://cloud.tencent.com/document/product/267/53308)。
6. 拉流转推功能仅提供内容拉取与推送服务，请确保内容已获得授权并符合内容传播相关的法律法规。若内容有侵权或违规相关问题，云直播会停止相关的功能服务并保留追究法律责任的权利。
 * @method Models\CreateLiveRecordResponse CreateLiveRecord(Models\CreateLiveRecordRequest $req) - 使用前提
  1. 录制文件存放于点播平台，所以用户如需使用录制功能，需首先自行开通点播服务。
  2. 录制文件存放后相关费用（含存储以及下行播放流量）按照点播平台计费方式收取，具体请参考 [对应文档](https://cloud.tencent.com/document/product/266/2838)。

- 模式说明
  该接口支持两种录制模式：
  1. 定时录制模式【默认模式】。
    需要传入开始时间与结束时间，录制任务根据起止时间自动开始与结束。在所设置结束时间过期之前（且未调用StopLiveRecord提前终止任务），录制任务都是有效的，期间多次断流然后重推都会启动录制任务。
  2. 实时视频录制模式。
    忽略传入的开始时间，在录制任务创建后立即开始录制，录制时长支持最大为30分钟，如果传入的结束时间与当前时间差大于30分钟，则按30分钟计算，实时视频录制主要用于录制精彩视频场景，时长建议控制在5分钟以内。

- 注意事项
  1. 调用接口超时设置应大于3秒，小于3秒重试以及按不同起止时间调用都有可能产生重复录制任务，进而导致额外录制费用。
  2. 受限于音视频文件格式（FLV/MP4/HLS）对编码类型的支持，视频编码类型支持 H.264，音频编码类型支持 AAC。
  3. 为避免恶意或非主观的频繁 API 请求，对定时录制模式最大创建任务数做了限制：其中，当天可以创建的最大任务数不超过4000（不含已删除的任务）；当前时刻并发运行的任务数不超过400。有超出此限制的需要提工单申请。
  4. 此调用方式暂时不支持海外推流录制。
 * @method Models\CreateLiveRecordRuleResponse CreateLiveRecordRule(Models\CreateLiveRecordRuleRequest $req) 创建录制规则，需要先调用[CreateLiveRecordTemplate](/document/product/267/32614)接口创建录制模板，将返回的模板id绑定到流使用。
<br>录制相关文档：[直播录制](/document/product/267/32739)。
 * @method Models\CreateLiveRecordTemplateResponse CreateLiveRecordTemplate(Models\CreateLiveRecordTemplateRequest $req) 创建录制模板，数量上限：50，成功返回模板id后，需要调用[CreateLiveRecordRule](/document/product/267/32615)接口，将模板id绑定到流进行使用。
<br>录制相关文档：[直播录制](/document/product/267/32739)。
 * @method Models\CreateLiveSmartEraseRuleResponse CreateLiveSmartEraseRule(Models\CreateLiveSmartEraseRuleRequest $req) 创建直播智能擦除规则。
 * @method Models\CreateLiveSmartEraseTemplateResponse CreateLiveSmartEraseTemplate(Models\CreateLiveSmartEraseTemplateRequest $req) 创建直播智能擦除模板。
 * @method Models\CreateLiveSnapshotRuleResponse CreateLiveSnapshotRule(Models\CreateLiveSnapshotRuleRequest $req) 创建截图规则，需要先调用[CreateLiveSnapshotTemplate](/document/product/267/32624)接口创建截图模板，然后将返回的模板 ID 绑定到流进行使用。
<br>截图相关文档：[直播截图](/document/product/267/32737)。
注意：单个域名仅支持关联一个截图模板。
 * @method Models\CreateLiveSnapshotTemplateResponse CreateLiveSnapshotTemplate(Models\CreateLiveSnapshotTemplateRequest $req) 创建截图模板，数量上限：50，成功返回模板id后，需要调用[CreateLiveSnapshotRule](/document/product/267/32625)接口，将模板id绑定到流使用。
<br>截图相关文档：[直播截图](/document/product/267/32737)。
 * @method Models\CreateLiveStreamMonitorResponse CreateLiveStreamMonitor(Models\CreateLiveStreamMonitorRequest $req) 该接口用来创建直播流监播任务。
 * @method Models\CreateLiveTimeShiftRuleResponse CreateLiveTimeShiftRule(Models\CreateLiveTimeShiftRuleRequest $req) 创建直播时移规则，需要先调用[CreateLiveTimeShiftTemplate](/document/product/267/86169)接口创建直播时移模板，将返回的模板id绑定到流使用。
<br>直播时移相关文档：[直播时移](/document/product/267/86134)。
 * @method Models\CreateLiveTimeShiftTemplateResponse CreateLiveTimeShiftTemplate(Models\CreateLiveTimeShiftTemplateRequest $req) 创建直播时移模板。
 * @method Models\CreateLiveTranscodeRuleResponse CreateLiveTranscodeRule(Models\CreateLiveTranscodeRuleRequest $req) 创建转码规则，数量上限：50，需要先调用[CreateLiveTranscodeTemplate](/document/product/267/32646)接口创建转码模板，将返回的模板id绑定到流使用。
<br>转码相关文档：[直播转封装及转码](/document/product/267/32736)。
 * @method Models\CreateLiveTranscodeTemplateResponse CreateLiveTranscodeTemplate(Models\CreateLiveTranscodeTemplateRequest $req) 创建转码模板，数量上限：50，成功返回模板id后，需要调用[CreateLiveTranscodeRule](/document/product/267/32647)接口，将返回的模板id绑定到流使用。
<br>转码相关文档：[直播转封装及转码](/document/product/267/32736)。
 * @method Models\CreateLiveWatermarkRuleResponse CreateLiveWatermarkRule(Models\CreateLiveWatermarkRuleRequest $req) 创建水印规则，需要先调用[AddLiveWatermark](/document/product/267/30154)接口添加水印，将返回的水印id绑定到流使用。
创建规则后生效时间为10分钟，规则仅对推流时间晚于配置生效时间的流有效，对正在直播的流不生效。
 * @method Models\CreateManagedEditingLiveResponse CreateManagedEditingLive(Models\CreateManagedEditingLiveRequest $req) 调用该接口，用于创建托管实时编辑。
 * @method Models\CreateManagedRealtimeSessionResponse CreateManagedRealtimeSession(Models\CreateManagedRealtimeSessionRequest $req) 调用该接口，用于创建托管实时会话。
 * @method Models\CreatePullStreamConfigResponse CreatePullStreamConfig(Models\CreatePullStreamConfigRequest $req) 创建临时拉流转推任务，目前限制添加10条任务。
该接口已下线,请使用新接口 CreateLivePullStreamTask。

注意：该接口用于创建临时拉流转推任务，
拉流源地址即 FromUrl 可以是腾讯或非腾讯数据源，
但转推目标地址即 ToUrl 目前限制为已注册的腾讯直播域名。
 * @method Models\CreateRecordTaskResponse CreateRecordTask(Models\CreateRecordTaskRequest $req) 创建一个在指定时间启动、结束的录制任务，并使用指定录制模板ID对应的配置进行录制。
- 使用前提
1. 录制文件存放于点播平台或对象存储内，所以用户如需使用录制功能，需首先自行开通点播服务或对象存储服务。
2. 录制文件存放后相关费用（含存储以及下行播放流量）按照点播平台计费方式收取，具体请参考[对应文档](https://cloud.tencent.com/document/product/266/2837)。
- 注意事项
1. 断流会结束当前录制并生成录制文件。在结束时间到达之前任务仍然有效，期间只要正常推流都会正常录制，与是否多次推、断流无关。
2. 使用上避免创建时间段相互重叠的录制任务。若同一条流当前存在多个时段重叠的任务，为避免重复录制系统将启动最多3个录制任务。
3. 创建的录制任务记录在平台侧只保留3个月。
4. 当前录制任务管理API（[CreateRecordTask](https://cloud.tencent.com/document/product/267/45983)/[StopRecordTask](https://cloud.tencent.com/document/product/267/45981)/[DeleteRecordTask](https://cloud.tencent.com/document/product/267/45982)）与旧API（CreateLiveRecord/StopLiveRecord/DeleteLiveRecord）不兼容，两套接口不能混用。
5. 避免 创建录制任务 与 推流 操作同时进行，可能导致因录制任务未生效而引起任务延迟启动问题，两者操作间隔建议大于3秒。
 * @method Models\CreateSceneVideoTaskResponse CreateSceneVideoTask(Models\CreateSceneVideoTaskRequest $req) 该接口用于创建场景化视频任务。
 * @method Models\CreateScreenshotTaskResponse CreateScreenshotTask(Models\CreateScreenshotTaskRequest $req) 创建一个在指定时间启动、结束的截图任务，并使用指定截图模板ID对应的配置进行截图。
- 注意事项
1. 断流会结束当前截图。在结束时间到达之前任务仍然有效，期间只要正常推流都会正常截图，与是否多次推、断流无关。
2. 使用上避免创建时间段相互重叠的截图任务。若同一条流当前存在多个时段重叠的任务，为避免重复系统将启动最多3个截图任务。
3. 创建的截图任务记录在平台侧只保留3个月。
4. 当前截图任务管理API（CreateScreenshotTask/StopScreenshotTask/DeleteScreenshotTask）与旧API（CreateLiveInstantSnapshot/StopLiveInstantSnapshot）不兼容，两套接口不能混用。
5. 避免 创建截图任务 与 推流 操作同时进行，可能导致因截图任务未生效而引起任务延迟启动问题，两者操作间隔建议大于3秒。
 * @method Models\CreateSubtitleTemplateResponse CreateSubtitleTemplate(Models\CreateSubtitleTemplateRequest $req) 创建单个字幕模板。
 * @method Models\CreateVideoRedrawTaskResponse CreateVideoRedrawTask(Models\CreateVideoRedrawTaskRequest $req) 创建AI转绘任务
 * @method Models\DeleteAuditImagesResponse DeleteAuditImages(Models\DeleteAuditImagesRequest $req) 直播审核图库删除图片。
 * @method Models\DeleteAuditKeywordLibResponse DeleteAuditKeywordLib(Models\DeleteAuditKeywordLibRequest $req) 删除关键词库，直播审核功能使用。
 * @method Models\DeleteAuditKeywordsResponse DeleteAuditKeywords(Models\DeleteAuditKeywordsRequest $req) 删除关键词信息。
 * @method Models\DeleteAuditRuleResponse DeleteAuditRule(Models\DeleteAuditRuleRequest $req) 删除审核规则。
 * @method Models\DeleteAuditTemplateResponse DeleteAuditTemplate(Models\DeleteAuditTemplateRequest $req) 删除审核模板。
 * @method Models\DeleteCasterResponse DeleteCaster(Models\DeleteCasterRequest $req) 该接口用来删除一个导播台的所有信息。
注意，调用该接口后，所有的导播台信息将被清除，包括正在直播的内容也将直接中断。
 * @method Models\DeleteCasterInputInfoResponse DeleteCasterInputInfo(Models\DeleteCasterInputInfoRequest $req) 该接口用来删除导播台中的输入源信息。
 * @method Models\DeleteCasterLayoutInfoResponse DeleteCasterLayoutInfo(Models\DeleteCasterLayoutInfoRequest $req) 该接口用来将布局信息从导播台中删除
 * @method Models\DeleteCasterMarkPicInfoResponse DeleteCasterMarkPicInfo(Models\DeleteCasterMarkPicInfoRequest $req) 该接口用来删除导播台某个Index对应的水印。
 * @method Models\DeleteCasterMarkWordInfoResponse DeleteCasterMarkWordInfo(Models\DeleteCasterMarkWordInfoRequest $req) 该接口用来删除导播台的文本配置。
 * @method Models\DeleteCasterOutputInfoResponse DeleteCasterOutputInfo(Models\DeleteCasterOutputInfoRequest $req) 该接口用来删除导播台的推流信息。
注：若删除推流到腾讯云直播源站配置，即OutputIndex为0，OutputType为1的推流配置，在重新启动主监后，系统会自动重新生成一个推流到腾讯云直播源站配置。
 * @method Models\DeleteCustomDictTemplateResponse DeleteCustomDictTemplate(Models\DeleteCustomDictTemplateRequest $req) 删除字幕热词模板。
 * @method Models\DeleteLiveAvatarCloneFigureResponse DeleteLiveAvatarCloneFigure(Models\DeleteLiveAvatarCloneFigureRequest $req) 调用该接口，用于删除已有的数字人直播间里面的话术。
 * @method Models\DeleteLiveAvatarRoomResponse DeleteLiveAvatarRoom(Models\DeleteLiveAvatarRoomRequest $req) 调用该接口，用于删除已有的数字人直播间。
 * @method Models\DeleteLiveAvatarScriptResponse DeleteLiveAvatarScript(Models\DeleteLiveAvatarScriptRequest $req) 调用该接口，用于删除已有的数字人直播间里面的话术。
 * @method Models\DeleteLiveCallbackRuleResponse DeleteLiveCallbackRule(Models\DeleteLiveCallbackRuleRequest $req) 删除回调规则。
 * @method Models\DeleteLiveCallbackTemplateResponse DeleteLiveCallbackTemplate(Models\DeleteLiveCallbackTemplateRequest $req) 删除回调模板。
 * @method Models\DeleteLiveDomainResponse DeleteLiveDomain(Models\DeleteLiveDomainRequest $req) 删除已添加的直播域名
 * @method Models\DeleteLivePadRuleResponse DeleteLivePadRule(Models\DeleteLivePadRuleRequest $req) 删除直播垫片规则。
 * @method Models\DeleteLivePadTemplateResponse DeleteLivePadTemplate(Models\DeleteLivePadTemplateRequest $req) 删除直播垫片模板。
 * @method Models\DeleteLivePullStreamTaskResponse DeleteLivePullStreamTask(Models\DeleteLivePullStreamTaskRequest $req) 删除接口 CreateLivePullStreamTask 创建的拉流任务。
注意：
1. 入参中的 TaskId 为 CreateLivePullStreamTask 接口创建时返回的TaskId。
2. 也可通过 DescribeLivePullStreamTasks 进行查询创建的任务。
 * @method Models\DeleteLiveRecordResponse DeleteLiveRecord(Models\DeleteLiveRecordRequest $req) 注：DeleteLiveRecord 接口仅用于删除录制任务记录，不具备停止录制的功能，也不能删除正在进行中的录制。如果需要停止录制任务，请使用终止录制[StopLiveRecord](/document/product/267/30146) 接口。
 * @method Models\DeleteLiveRecordRuleResponse DeleteLiveRecordRule(Models\DeleteLiveRecordRuleRequest $req) 删除录制规则。
 * @method Models\DeleteLiveRecordTemplateResponse DeleteLiveRecordTemplate(Models\DeleteLiveRecordTemplateRequest $req) 删除录制模板。
 * @method Models\DeleteLiveSmartEraseRuleResponse DeleteLiveSmartEraseRule(Models\DeleteLiveSmartEraseRuleRequest $req) 删除直播智能擦除规则。
 * @method Models\DeleteLiveSmartEraseTemplateResponse DeleteLiveSmartEraseTemplate(Models\DeleteLiveSmartEraseTemplateRequest $req) 删除直播智能擦除模板。
 * @method Models\DeleteLiveSnapshotRuleResponse DeleteLiveSnapshotRule(Models\DeleteLiveSnapshotRuleRequest $req) 删除截图规则。
 * @method Models\DeleteLiveSnapshotTemplateResponse DeleteLiveSnapshotTemplate(Models\DeleteLiveSnapshotTemplateRequest $req) 删除截图模板
 * @method Models\DeleteLiveStreamMonitorResponse DeleteLiveStreamMonitor(Models\DeleteLiveStreamMonitorRequest $req) 该接口用来删除直播流监播任务。
 * @method Models\DeleteLiveTimeShiftRuleResponse DeleteLiveTimeShiftRule(Models\DeleteLiveTimeShiftRuleRequest $req) 删除直播时移规则。
 * @method Models\DeleteLiveTimeShiftTemplateResponse DeleteLiveTimeShiftTemplate(Models\DeleteLiveTimeShiftTemplateRequest $req) 删除直播时移模板。
 * @method Models\DeleteLiveTranscodeRuleResponse DeleteLiveTranscodeRule(Models\DeleteLiveTranscodeRuleRequest $req) 删除转码规则。
DomainName+AppName+StreamName+TemplateId唯一标识单个转码规则，如需删除需要强匹配。其中TemplateId必填，其余参数为空时也需要传空字符串进行强匹配。
 * @method Models\DeleteLiveTranscodeTemplateResponse DeleteLiveTranscodeTemplate(Models\DeleteLiveTranscodeTemplateRequest $req) 删除转码模板。
 * @method Models\DeleteLiveWatermarkResponse DeleteLiveWatermark(Models\DeleteLiveWatermarkRequest $req) 删除水印。
 * @method Models\DeleteLiveWatermarkRuleResponse DeleteLiveWatermarkRule(Models\DeleteLiveWatermarkRuleRequest $req) 删除水印规则
 * @method Models\DeletePullStreamConfigResponse DeletePullStreamConfig(Models\DeletePullStreamConfigRequest $req) 删除直播拉流配置。该接口已下线,请使用新接口 DeleteLivePullStreamTask。
 * @method Models\DeleteRecordTaskResponse DeleteRecordTask(Models\DeleteRecordTaskRequest $req) 删除录制任务配置。删除操作不影响正在运行当中的任务，仅对删除之后新的推流有效。
 * @method Models\DeleteScreenshotTaskResponse DeleteScreenshotTask(Models\DeleteScreenshotTaskRequest $req) 删除截图任务配置。删除操作不影响正在运行当中的任务，仅对删除之后新的推流有效。
 * @method Models\DeleteSubtitleTemplateResponse DeleteSubtitleTemplate(Models\DeleteSubtitleTemplateRequest $req) 删除字幕模板。
 * @method Models\DescribeAIGCTaskStatusResponse DescribeAIGCTaskStatus(Models\DescribeAIGCTaskStatusRequest $req) 查询视频转绘任务
 * @method Models\DescribeAllStreamPlayInfoListResponse DescribeAllStreamPlayInfoList(Models\DescribeAllStreamPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
输入某个时间点（1分钟维度），查询该时间点所有流的下行信息。
 * @method Models\DescribeAreaBillBandwidthAndFluxListResponse DescribeAreaBillBandwidthAndFluxList(Models\DescribeAreaBillBandwidthAndFluxListRequest $req) 海外分区直播播放带宽和流量数据查询。
 * @method Models\DescribeAuditGroupTagResponse DescribeAuditGroupTag(Models\DescribeAuditGroupTagRequest $req) 获取标签组分类数据，直播审核中。
 * @method Models\DescribeAuditImagesResponse DescribeAuditImages(Models\DescribeAuditImagesRequest $req) 直播审核图库获取图片。
 * @method Models\DescribeAuditKeywordLibsResponse DescribeAuditKeywordLibs(Models\DescribeAuditKeywordLibsRequest $req) 获取关键词库列表，直播审核功能使用。
 * @method Models\DescribeAuditKeywordsResponse DescribeAuditKeywords(Models\DescribeAuditKeywordsRequest $req) 获取关键词信息。
 * @method Models\DescribeAuditRulesResponse DescribeAuditRules(Models\DescribeAuditRulesRequest $req) 获取审核规则列表。
 * @method Models\DescribeAuditTemplateResponse DescribeAuditTemplate(Models\DescribeAuditTemplateRequest $req) 获取单个审核模板。
 * @method Models\DescribeAuditTemplatesResponse DescribeAuditTemplates(Models\DescribeAuditTemplatesRequest $req) 返回当前用户的审核模板列表。
 * @method Models\DescribeAvatarEditingLiveResponse DescribeAvatarEditingLive(Models\DescribeAvatarEditingLiveRequest $req) 调用该接口，查询实时编辑视频流状态。
 * @method Models\DescribeAvatarEditingSwitchResultResponse DescribeAvatarEditingSwitchResult(Models\DescribeAvatarEditingSwitchResultRequest $req) 调用该接口，查询切换实时编辑场景后结果。
 * @method Models\DescribeAvatarRealtimeSessionResponse DescribeAvatarRealtimeSession(Models\DescribeAvatarRealtimeSessionRequest $req) 调用该接口，查询数字人直播间信息列表。
 * @method Models\DescribeBackupStreamListResponse DescribeBackupStreamList(Models\DescribeBackupStreamListRequest $req) 返回正在直播中的流列表。适用于推流成功后查询在线流信息。

注意：
1. 该接口仅提供辅助查询在线流列表功能，业务重要场景不可强依赖该接口。
2. 该接口仅适用于流数少于2万路的情况，对于流数较大用户请联系售后。
 * @method Models\DescribeBillBandwidthAndFluxListResponse DescribeBillBandwidthAndFluxList(Models\DescribeBillBandwidthAndFluxListRequest $req) 直播播放带宽和流量数据查询。
 * @method Models\DescribeCallbackRecordsListResponse DescribeCallbackRecordsList(Models\DescribeCallbackRecordsListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
用于查询回调事件。
 * @method Models\DescribeCasterResponse DescribeCaster(Models\DescribeCasterRequest $req) 查询导播台信息接口，用来查询导播台状态、描述、输出长、宽等信息
 * @method Models\DescribeCasterDisplayInfoResponse DescribeCasterDisplayInfo(Models\DescribeCasterDisplayInfoRequest $req) 查询导播台PVW任务和PGM任务的展示信息，包括使用的布局、水印、字幕等信息。
 * @method Models\DescribeCasterEmergencyStatusResponse DescribeCasterEmergencyStatus(Models\DescribeCasterEmergencyStatusRequest $req) 该接口用查询导播台的备播状态
 * @method Models\DescribeCasterInputInfosResponse DescribeCasterInputInfos(Models\DescribeCasterInputInfosRequest $req) 该接口用来查询导播台的输入源信息列表。
 * @method Models\DescribeCasterLayoutInfosResponse DescribeCasterLayoutInfos(Models\DescribeCasterLayoutInfosRequest $req) 该接口用来查询某个导播台的布局列表
 * @method Models\DescribeCasterListResponse DescribeCasterList(Models\DescribeCasterListRequest $req) 该接口用来查询账号下所有的导播台列表
 * @method Models\DescribeCasterMarkPicInfosResponse DescribeCasterMarkPicInfos(Models\DescribeCasterMarkPicInfosRequest $req) 该接口用来查询某个导播台的水印列表。
 * @method Models\DescribeCasterMarkWordInfosResponse DescribeCasterMarkWordInfos(Models\DescribeCasterMarkWordInfosRequest $req) 该接口用来查询某个导播台的文本列表。
 * @method Models\DescribeCasterOutputInfosResponse DescribeCasterOutputInfos(Models\DescribeCasterOutputInfosRequest $req) 该接口用来查询某个导播台的推流信息列表。
 * @method Models\DescribeCasterPlayUrlResponse DescribeCasterPlayUrl(Models\DescribeCasterPlayUrlRequest $req) 该接口用来获取导播台视频流的播放url，用来在页面上拉流展示。
 * @method Models\DescribeCasterTransitionTypesResponse DescribeCasterTransitionTypes(Models\DescribeCasterTransitionTypesRequest $req) 该接口用来获取所有的转场名称及其对应的素材url。
 * @method Models\DescribeCasterUserStatusResponse DescribeCasterUserStatus(Models\DescribeCasterUserStatusRequest $req) 本接口用来查询当前APPID导播台业务状态
 * @method Models\DescribeConcurrentRecordStreamNumResponse DescribeConcurrentRecordStreamNum(Models\DescribeConcurrentRecordStreamNumRequest $req) 查询并发录制路数，对慢直播和普通直播适用。
 * @method Models\DescribeCustomDictTemplateResponse DescribeCustomDictTemplate(Models\DescribeCustomDictTemplateRequest $req) 获取单个字幕热词模板。
 * @method Models\DescribeCustomDictTemplatesResponse DescribeCustomDictTemplates(Models\DescribeCustomDictTemplatesRequest $req) 返回当前用户的字幕热词模板列表。
 * @method Models\DescribeDeliverBandwidthListResponse DescribeDeliverBandwidthList(Models\DescribeDeliverBandwidthListRequest $req) 查询直播转推计费带宽，查询时间范围最大支持3个月内的数据，时间跨度最长31天。
 * @method Models\DescribeDeliverLogDownListResponse DescribeDeliverLogDownList(Models\DescribeDeliverLogDownListRequest $req) 批量获取转推日志的URL。
 * @method Models\DescribeDomainBlackWhiteIpListResponse DescribeDomainBlackWhiteIpList(Models\DescribeDomainBlackWhiteIpListRequest $req) 获取播放域名，ip 访问控制，黑白名单信息。
 * @method Models\DescribeGroupProIspPlayInfoListResponse DescribeGroupProIspPlayInfoList(Models\DescribeGroupProIspPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询按省份和运营商分组的下行播放数据。
 * @method Models\DescribeHttpStatusInfoListResponse DescribeHttpStatusInfoList(Models\DescribeHttpStatusInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询某段时间内5分钟粒度的各播放http状态码的个数。
备注：数据延迟1小时，如10:00-10:59点的数据12点才能查到。
 * @method Models\DescribeLiveAvatarBackgroundListResponse DescribeLiveAvatarBackgroundList(Models\DescribeLiveAvatarBackgroundListRequest $req) 调用该接口，获取可用的数字人背景列表信息列表。根据入参，可返回官方预设背景，以及用户上传背景。
 * @method Models\DescribeLiveAvatarCloneFigureListResponse DescribeLiveAvatarCloneFigureList(Models\DescribeLiveAvatarCloneFigureListRequest $req) 调用该接口，查询数字人直播间信息列表。
 * @method Models\DescribeLiveAvatarImageListResponse DescribeLiveAvatarImageList(Models\DescribeLiveAvatarImageListRequest $req) 调用该接口，获取可用的数字人形象信息列表。包括官方预制形象，以及个人定制形象。
 * @method Models\DescribeLiveAvatarRoomsResponse DescribeLiveAvatarRooms(Models\DescribeLiveAvatarRoomsRequest $req) 调用该接口，查询数字人直播间信息列表。
 * @method Models\DescribeLiveAvatarScriptsResponse DescribeLiveAvatarScripts(Models\DescribeLiveAvatarScriptsRequest $req) 调用该接口，查询数字人直播间话术信息列表。新增产品ID参数
 * @method Models\DescribeLiveAvatarTemporaryScriptListResponse DescribeLiveAvatarTemporaryScriptList(Models\DescribeLiveAvatarTemporaryScriptListRequest $req) 调用该接口，用于查询临时驱动数字人播报话术列表。
 * @method Models\DescribeLiveAvatarTimbreListResponse DescribeLiveAvatarTimbreList(Models\DescribeLiveAvatarTimbreListRequest $req) 调用该接口，获取可用的数字人声音信息列表。包括官方预制音色，以及个人复刻音色。
 * @method Models\DescribeLiveCallbackRulesResponse DescribeLiveCallbackRules(Models\DescribeLiveCallbackRulesRequest $req) 获取回调规则列表
 * @method Models\DescribeLiveCallbackTemplateResponse DescribeLiveCallbackTemplate(Models\DescribeLiveCallbackTemplateRequest $req) 获取单个回调模板。
 * @method Models\DescribeLiveCallbackTemplatesResponse DescribeLiveCallbackTemplates(Models\DescribeLiveCallbackTemplatesRequest $req) 获取回调模板列表
 * @method Models\DescribeLiveCertResponse DescribeLiveCert(Models\DescribeLiveCertRequest $req) 获取证书信息
 * @method Models\DescribeLiveCertsResponse DescribeLiveCerts(Models\DescribeLiveCertsRequest $req) 获取证书信息列表
 * @method Models\DescribeLiveCloudEffectConfigResponse DescribeLiveCloudEffectConfig(Models\DescribeLiveCloudEffectConfigRequest $req) 使用该接口查询云端特效配置信息。
 * @method Models\DescribeLiveCloudEffectListResponse DescribeLiveCloudEffectList(Models\DescribeLiveCloudEffectListRequest $req) 使用该接口查询云端特效列表，特效列表中包含一部分官方精品特效，同时包含用户自定义生成的特效。
 * @method Models\DescribeLiveDelayInfoListResponse DescribeLiveDelayInfoList(Models\DescribeLiveDelayInfoListRequest $req) 获取直播延播列表。
 * @method Models\DescribeLiveDomainResponse DescribeLiveDomain(Models\DescribeLiveDomainRequest $req) 查询直播域名信息。
 * @method Models\DescribeLiveDomainCertResponse DescribeLiveDomainCert(Models\DescribeLiveDomainCertRequest $req) 获取域名证书信息。
 * @method Models\DescribeLiveDomainCertBindingsResponse DescribeLiveDomainCertBindings(Models\DescribeLiveDomainCertBindingsRequest $req) 查询绑定证书的域名列表。
 * @method Models\DescribeLiveDomainPlayInfoListResponse DescribeLiveDomainPlayInfoList(Models\DescribeLiveDomainPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询实时的域名维度下行播放数据，由于数据处理有耗时，接口默认查询4分钟前的准实时数据。
 * @method Models\DescribeLiveDomainRefererResponse DescribeLiveDomainReferer(Models\DescribeLiveDomainRefererRequest $req) 查询直播域名 Referer 黑白名单配置。
由于 Referer 信息包含在 http 协议中，在开启配置后，播放协议为 rtmp 或 WebRTC 不会校验 Referer 配置，仍可正常播放。如需配置 Referer 鉴权建议使用 http-flv 或 http-hls 协议播放。
 * @method Models\DescribeLiveDomainsResponse DescribeLiveDomains(Models\DescribeLiveDomainsRequest $req) 根据域名状态、类型等信息查询用户的域名信息。
 * @method Models\DescribeLiveEnhanceInfoListResponse DescribeLiveEnhanceInfoList(Models\DescribeLiveEnhanceInfoListRequest $req) 查询直播增强用量明细信息。
 * @method Models\DescribeLivePackageInfoResponse DescribeLivePackageInfo(Models\DescribeLivePackageInfoRequest $req) 查询用户套餐包总量、使用量、剩余量、包状态、购买时间和过期时间等。
 * @method Models\DescribeLivePadRulesResponse DescribeLivePadRules(Models\DescribeLivePadRulesRequest $req) 获取直播垫片规则列表。
 * @method Models\DescribeLivePadStreamListResponse DescribeLivePadStreamList(Models\DescribeLivePadStreamListRequest $req) 使用该接口查询垫片流列表。垫片流状态更新存在一定延迟，可间隔30秒以上查询，避免频繁查询该接口。
 * @method Models\DescribeLivePadTemplateResponse DescribeLivePadTemplate(Models\DescribeLivePadTemplateRequest $req) 获取单个直播垫片模板
 * @method Models\DescribeLivePadTemplatesResponse DescribeLivePadTemplates(Models\DescribeLivePadTemplatesRequest $req) 获取直播垫片模板。
 * @method Models\DescribeLivePlayAuthKeyResponse DescribeLivePlayAuthKey(Models\DescribeLivePlayAuthKeyRequest $req) 查询播放鉴权key。
 * @method Models\DescribeLivePullStreamTaskStatusResponse DescribeLivePullStreamTaskStatus(Models\DescribeLivePullStreamTaskStatusRequest $req) 查询直播拉流任务状态信息。
 * @method Models\DescribeLivePullStreamTasksResponse DescribeLivePullStreamTasks(Models\DescribeLivePullStreamTasksRequest $req) 查询使用 CreateLivePullStreamTask 接口创建的直播拉流任务。
排序方式：默认按更新时间 倒序排列。
 * @method Models\DescribeLivePushAuthKeyResponse DescribeLivePushAuthKey(Models\DescribeLivePushAuthKeyRequest $req) 查询直播推流鉴权key
 * @method Models\DescribeLiveRecordRulesResponse DescribeLiveRecordRules(Models\DescribeLiveRecordRulesRequest $req) 获取录制规则列表
 * @method Models\DescribeLiveRecordTemplateResponse DescribeLiveRecordTemplate(Models\DescribeLiveRecordTemplateRequest $req) 获取单个录制模板。
 * @method Models\DescribeLiveRecordTemplatesResponse DescribeLiveRecordTemplates(Models\DescribeLiveRecordTemplatesRequest $req) 获取录制模板列表。
 * @method Models\DescribeLiveSmartEraseRulesResponse DescribeLiveSmartEraseRules(Models\DescribeLiveSmartEraseRulesRequest $req) 获取直播智能擦除规则列表。
 * @method Models\DescribeLiveSmartEraseTemplateResponse DescribeLiveSmartEraseTemplate(Models\DescribeLiveSmartEraseTemplateRequest $req) 获取单个直播智能擦除模板
 * @method Models\DescribeLiveSmartEraseTemplatesResponse DescribeLiveSmartEraseTemplates(Models\DescribeLiveSmartEraseTemplatesRequest $req) 获取直播智能擦除模板。
 * @method Models\DescribeLiveSnapshotRulesResponse DescribeLiveSnapshotRules(Models\DescribeLiveSnapshotRulesRequest $req) 获取截图规则列表
 * @method Models\DescribeLiveSnapshotTemplateResponse DescribeLiveSnapshotTemplate(Models\DescribeLiveSnapshotTemplateRequest $req) 获取单个截图模板。
 * @method Models\DescribeLiveSnapshotTemplatesResponse DescribeLiveSnapshotTemplates(Models\DescribeLiveSnapshotTemplatesRequest $req) 获取截图模板列表。
 * @method Models\DescribeLiveStreamEventListResponse DescribeLiveStreamEventList(Models\DescribeLiveStreamEventListRequest $req) 用于查询推断流事件。<br>

注意：
1. 该接口提供离线推断流记录查询功能，不可作为重要业务场景强依赖接口。
2. 该接口可通过使用IsFilter进行过滤，返回推流历史记录。
 * @method Models\DescribeLiveStreamMonitorResponse DescribeLiveStreamMonitor(Models\DescribeLiveStreamMonitorRequest $req) 该接口用来查询某个特定监播任务的配置。
 * @method Models\DescribeLiveStreamMonitorListResponse DescribeLiveStreamMonitorList(Models\DescribeLiveStreamMonitorListRequest $req) 该接口用来查询直播流监播任务配置的列表信息。
 * @method Models\DescribeLiveStreamOnlineListResponse DescribeLiveStreamOnlineList(Models\DescribeLiveStreamOnlineListRequest $req) 返回正在直播中的流列表。适用于推流成功后查询在线流信息。

注意：
1. 该接口仅提供辅助查询在线流列表功能，业务重要场景不可强依赖该接口。
2. 该接口仅适用于流数少于2万路的情况，对于流数较大用户请联系售后。
 * @method Models\DescribeLiveStreamPublishedListResponse DescribeLiveStreamPublishedList(Models\DescribeLiveStreamPublishedListRequest $req) 返回已经推过流的流列表。<br>
注意：分页最多支持查询1万条记录，可通过调整查询时间范围来获取更多数据。
 * @method Models\DescribeLiveStreamPushInfoListResponse DescribeLiveStreamPushInfoList(Models\DescribeLiveStreamPushInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询所有实时流的推流信息，包括客户端IP，服务端IP，帧率，码率，域名，开始推流时间。
 * @method Models\DescribeLiveStreamStateResponse DescribeLiveStreamState(Models\DescribeLiveStreamStateRequest $req) 返回直播中、无推流或者禁播等状态。

使用建议：
该接口提供实时流状态查询功能，鉴于网络抖动等一些不可抗因素，使用该接口作为判断主播是否开播等重要业务场景时，请参考以下使用建议。
1. 优先使用业务自身的房间开关播逻辑，判断主播是否在线，譬如客户端开播信令和主播在线心跳等。
2. 对于没有房间管理的直播场景，可以结合以下方案综合判断。
2.1 根据[推断流事件通知](/document/product/267/20388) 判断主播在线状态。
2.2 通过定时（间隔>1min）查询[直播中的流接口](/document/api/267/20472)，判断主播是否在线。
2.3 通过 本接口 查询直播流状态，判断主播是否在线。
2.4 以上任一方式判断为在线，都认为主播开播中，并且接口查询超时或解析异常时，也默认为在线，减少对业务的影响。
 * @method Models\DescribeLiveTimeShiftBillInfoListResponse DescribeLiveTimeShiftBillInfoList(Models\DescribeLiveTimeShiftBillInfoListRequest $req) 提供给客户对账，按天统计，维度：推流域名、时移文件时长（累加）、配置天数（不累加）、时移总时长（累加）。
 * @method Models\DescribeLiveTimeShiftRulesResponse DescribeLiveTimeShiftRules(Models\DescribeLiveTimeShiftRulesRequest $req) 获取直播时移规则列表。
 * @method Models\DescribeLiveTimeShiftTemplatesResponse DescribeLiveTimeShiftTemplates(Models\DescribeLiveTimeShiftTemplatesRequest $req) 获取直播时移模板。
 * @method Models\DescribeLiveTimeShiftWriteSizeInfoListResponse DescribeLiveTimeShiftWriteSizeInfoList(Models\DescribeLiveTimeShiftWriteSizeInfoListRequest $req) 支持直播时移写入量数据查询。
 * @method Models\DescribeLiveTranscodeDetailInfoResponse DescribeLiveTranscodeDetailInfo(Models\DescribeLiveTranscodeDetailInfoRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
支持查询某天或某段时间的转码详细信息。由于转码数据量较大，如果查询时间跨度太长可能会拉不到数据，可以尝试将查询时间范围缩小些再重试。
 * @method Models\DescribeLiveTranscodeRulesResponse DescribeLiveTranscodeRules(Models\DescribeLiveTranscodeRulesRequest $req) 获取转码规则列表
 * @method Models\DescribeLiveTranscodeTemplateResponse DescribeLiveTranscodeTemplate(Models\DescribeLiveTranscodeTemplateRequest $req) 获取单个转码模板。
 * @method Models\DescribeLiveTranscodeTemplatesResponse DescribeLiveTranscodeTemplates(Models\DescribeLiveTranscodeTemplatesRequest $req) 获取转码模板列表。
 * @method Models\DescribeLiveTranscodeTotalInfoResponse DescribeLiveTranscodeTotalInfo(Models\DescribeLiveTranscodeTotalInfoRequest $req) 查询转码总量数据，可查询近三个月内的数据。
注意：
如果是查询某一天内，则返回5分钟粒度数据；
如果是查询跨天或指定域名， 则返回1小时粒度数据。
 * @method Models\DescribeLiveWatermarkResponse DescribeLiveWatermark(Models\DescribeLiveWatermarkRequest $req) 获取单个水印信息。
 * @method Models\DescribeLiveWatermarkRulesResponse DescribeLiveWatermarkRules(Models\DescribeLiveWatermarkRulesRequest $req) 获取水印规则列表。
 * @method Models\DescribeLiveWatermarksResponse DescribeLiveWatermarks(Models\DescribeLiveWatermarksRequest $req) 查询水印列表。
 * @method Models\DescribeLiveXP2PDetailInfoListResponse DescribeLiveXP2PDetailInfoList(Models\DescribeLiveXP2PDetailInfoListRequest $req) P2P流数据查询接口，用来获取流量、卡播和起播信息。
 * @method Models\DescribeLogDownloadListResponse DescribeLogDownloadList(Models\DescribeLogDownloadListRequest $req) 批量获取日志URL。
日志数据打包存在一定延迟，24小时后数据包趋于完整。
 * @method Models\DescribeMonitorReportResponse DescribeMonitorReport(Models\DescribeMonitorReportRequest $req) 用来查询监播场次7天内的智能识别、断流、低帧率等信息的汇总报告。
 * @method Models\DescribeOriginStreamInfoResponse DescribeOriginStreamInfo(Models\DescribeOriginStreamInfoRequest $req) 获取直播源站配置信息，支持直播源站格式。
 * @method Models\DescribeOriginWhiteIpListResponse DescribeOriginWhiteIpList(Models\DescribeOriginWhiteIpListRequest $req) 获取直播源站的拉流IP白名单列表
 * @method Models\DescribePlayErrorCodeDetailInfoListResponse DescribePlayErrorCodeDetailInfoList(Models\DescribePlayErrorCodeDetailInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询下行播放错误码信息，某段时间内1分钟粒度的各http错误码出现的次数，包括4xx，5xx。
 * @method Models\DescribePlayErrorCodeSumInfoListResponse DescribePlayErrorCodeSumInfoList(Models\DescribePlayErrorCodeSumInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询下行播放错误码信息。
 * @method Models\DescribeProIspPlaySumInfoListResponse DescribeProIspPlaySumInfoList(Models\DescribeProIspPlaySumInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询某段时间内每个国家地区每个省份每个运营商的平均每秒流量，总流量，总请求数信息。
 * @method Models\DescribeProvinceIspPlayInfoListResponse DescribeProvinceIspPlayInfoList(Models\DescribeProvinceIspPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询某省份某运营商下行播放数据，包括带宽，流量，请求数，并发连接数信息。
 * @method Models\DescribePullStreamConfigsResponse DescribePullStreamConfigs(Models\DescribePullStreamConfigsRequest $req) 查询直播拉流配置。该接口已下线,请使用新接口 DescribeLivePullStreamTasks。
 * @method Models\DescribePullTransformPushInfoResponse DescribePullTransformPushInfo(Models\DescribePullTransformPushInfoRequest $req) 查询拉流转推任务的时长信息。
 * @method Models\DescribePullTransformPushInfoListResponse DescribePullTransformPushInfoList(Models\DescribePullTransformPushInfoListRequest $req) 查询拉流转推任务流数据统计信息。
 * @method Models\DescribePushBandwidthAndFluxListResponse DescribePushBandwidthAndFluxList(Models\DescribePushBandwidthAndFluxListRequest $req) 直播推流带宽和流量数据查询。
推流计费会先取全球推流用量和全球播放用量进行比较，满足计费条件后再按各地区用量出账。详情参见[计费文档](https://cloud.tencent.com/document/product/267/34175)。
 * @method Models\DescribeRecordTaskResponse DescribeRecordTask(Models\DescribeRecordTaskRequest $req) 查询指定时间段范围内启动和结束的录制任务列表。
- 使用前提
1. 仅用于查询由 CreateRecordTask 接口创建的录制任务。
2. 不能查询被 DeleteRecordTask 接口删除以及已过期（平台侧保留3个月）的录制任务。
 * @method Models\DescribeSceneVideoTaskResponse DescribeSceneVideoTask(Models\DescribeSceneVideoTaskRequest $req) 该接口用于查询场景化视频任务进展及结果。
 * @method Models\DescribeScreenShotSheetNumListResponse DescribeScreenShotSheetNumList(Models\DescribeScreenShotSheetNumListRequest $req) 接口用来查询直播增值业务--截图的张数
 * @method Models\DescribeScreenshotTaskResponse DescribeScreenshotTask(Models\DescribeScreenshotTaskRequest $req) 查询指定时间段范围内启动和结束的截图任务列表。
- 使用前提
1. 仅用于查询由 CreateScreenshotTask接口创建的截图任务。
2. 不能查询被 DeleteScreenshotTask接口删除以及已过期（平台侧保留3个月）的截图任务。
 * @method Models\DescribeStreamDayPlayInfoListResponse DescribeStreamDayPlayInfoList(Models\DescribeStreamDayPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询天维度每条流的播放数据，包括总流量等。
 * @method Models\DescribeStreamPackageIngestStatisticsResponse DescribeStreamPackageIngestStatistics(Models\DescribeStreamPackageIngestStatisticsRequest $req) DescribeStreamPackageIngestStatistics
 * @method Models\DescribeStreamPackageOutputStatisticsResponse DescribeStreamPackageOutputStatistics(Models\DescribeStreamPackageOutputStatisticsRequest $req) 查询媒体包装输出用量信息
 * @method Models\DescribeStreamPackageRemuxStatisticsResponse DescribeStreamPackageRemuxStatistics(Models\DescribeStreamPackageRemuxStatisticsRequest $req) DescribeStreamPackageRemuxStatistics
 * @method Models\DescribeStreamPlayInfoListResponse DescribeStreamPlayInfoList(Models\DescribeStreamPlayInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询播放数据，支持按流名称查询详细播放数据，也可按播放域名查询详细总数据，数据延迟4分钟左右。
 * @method Models\DescribeStreamPushInfoListResponse DescribeStreamPushInfoList(Models\DescribeStreamPushInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询流id的上行推流质量数据，包括音视频的帧率，码率，流逝时间，编码格式等。
 * @method Models\DescribeSubtitleTemplateResponse DescribeSubtitleTemplate(Models\DescribeSubtitleTemplateRequest $req) 获取单个字幕模板。
 * @method Models\DescribeSubtitleTemplatesResponse DescribeSubtitleTemplates(Models\DescribeSubtitleTemplatesRequest $req) 返回当前用户的字幕模板列表。
 * @method Models\DescribeTimeShiftRecordDetailResponse DescribeTimeShiftRecordDetail(Models\DescribeTimeShiftRecordDetailRequest $req) 前提调用 DescribeTimeShiftStreamList 获得请求必要参数。查询指定范围内的时移流录制详情，最大支持24小时范围查询。
 * @method Models\DescribeTimeShiftStreamListResponse DescribeTimeShiftStreamList(Models\DescribeTimeShiftStreamListRequest $req) 查询某个时间范围内所有时移流列表。最大支持查询24小时内的数据。
 * @method Models\DescribeTopClientIpSumInfoListResponse DescribeTopClientIpSumInfoList(Models\DescribeTopClientIpSumInfoListRequest $req) 该接口为监控数据接口，数据采集及统计方式与计费数据不同，仅供运营分析使用，不能用于计费对账参考。
查询某段时间top n客户端ip汇总信息（暂支持top 1000）
 * @method Models\DescribeTranscodeTaskNumResponse DescribeTranscodeTaskNum(Models\DescribeTranscodeTaskNumRequest $req) 查询转码任务数。
 * @method Models\DescribeUploadStreamNumsResponse DescribeUploadStreamNums(Models\DescribeUploadStreamNumsRequest $req) 直播上行路数查询。
数据延迟3小时左右。
 * @method Models\DescribeVisitTopSumInfoListResponse DescribeVisitTopSumInfoList(Models\DescribeVisitTopSumInfoListRequest $req) 查询某时间段top n的域名或流id信息（暂支持top 1000）。
 * @method Models\DropLiveStreamResponse DropLiveStream(Models\DropLiveStreamRequest $req) 断开推流连接，但可以重新推流。
注：对已经不活跃的流，调用该断流接口时，接口返回成功。
 * @method Models\EnableLiveDomainResponse EnableLiveDomain(Models\EnableLiveDomainRequest $req) 启用状态为停用的直播域名。
 * @method Models\EnableOptimalSwitchingResponse EnableOptimalSwitching(Models\EnableOptimalSwitchingRequest $req) 启用择优调度。
注意：流维度的择优调度，当主备流结束后自动失效。
 * @method Models\EnhanceAvatarEditingPromptResponse EnhanceAvatarEditingPrompt(Models\EnhanceAvatarEditingPromptRequest $req) 调用该接口，用于增强实时编辑提示词。
 * @method Models\ForbidLiveDomainResponse ForbidLiveDomain(Models\ForbidLiveDomainRequest $req) 停止使用某个直播域名。
 * @method Models\ForbidLiveStreamResponse ForbidLiveStream(Models\ForbidLiveStreamRequest $req) 禁止某条流的推送，可以预设某个时刻将流恢复。
注意：
1. 默认只要流名称正确，禁推就会生效。
2. 如需要推流域名+推流路径+流名称 强匹配生效禁推，需提单联系售后开启配置。
3. 如果配置了域名分组，需填写准确推流域名，才可断掉当前推流。
 * @method Models\GenerateLiveAvatarScriptBroadcastResponse GenerateLiveAvatarScriptBroadcast(Models\GenerateLiveAvatarScriptBroadcastRequest $req) 调用该接口，用于触发话术播报生成，并返回音频播报URL。
 * @method Models\InsertTaskTemporaryFilesResponse InsertTaskTemporaryFiles(Models\InsertTaskTemporaryFilesRequest $req) 可通过调用该接口，对点播源的直播拉流任务进行插播操作。
注意：
1. 仅支持对有效且运行中的点播源任务进行插播操作。
2. 拉转推插播文件时，事件及回调中的索引均保持为插播前的值。
 * @method Models\InterruptAvatarRealtimeResponse InterruptAvatarRealtime(Models\InterruptAvatarRealtimeRequest $req) 调用该接口，用于停止数字人直播间。
 * @method Models\ModifyAuditKeywordLibResponse ModifyAuditKeywordLib(Models\ModifyAuditKeywordLibRequest $req) 更新关键词库信息，直播审核功能使用。
 * @method Models\ModifyAuditTemplateResponse ModifyAuditTemplate(Models\ModifyAuditTemplateRequest $req) 修改审核模板。
 * @method Models\ModifyCasterResponse ModifyCaster(Models\ModifyCasterRequest $req) 该接口用来设置导播台的描述、名称、录制模板id等参数。
 * @method Models\ModifyCasterInputInfoResponse ModifyCasterInputInfo(Models\ModifyCasterInputInfoRequest $req) 该接口用来修改已经设置过的输入源信息，如源地址，源类型等。
设置前，需保证待修改的输入源已经存在。若不存在，需使用AddCasterInputInfo接口。
 * @method Models\ModifyCasterLayoutInfoResponse ModifyCasterLayoutInfo(Models\ModifyCasterLayoutInfoRequest $req) 该接口用来修改布局参数
 * @method Models\ModifyCasterMarkPicInfoResponse ModifyCasterMarkPicInfo(Models\ModifyCasterMarkPicInfoRequest $req) 该接口用来修改导播台水印信息。
注意，修改的Index对应的水印需已存在
 * @method Models\ModifyCasterMarkWordInfoResponse ModifyCasterMarkWordInfo(Models\ModifyCasterMarkWordInfoRequest $req) 该接口用来修改导播台文本配置。
 * @method Models\ModifyCasterOutputInfoResponse ModifyCasterOutputInfo(Models\ModifyCasterOutputInfoRequest $req) 该接口用来修改导播台的推流信息。
注：只有在主监启动前设置才生效，主监启动后设置，下次推流生效。
 * @method Models\ModifyCustomDictTemplateResponse ModifyCustomDictTemplate(Models\ModifyCustomDictTemplateRequest $req) 新增自定义词库模板。
 * @method Models\ModifyLiveAvatarRoomResponse ModifyLiveAvatarRoom(Models\ModifyLiveAvatarRoomRequest $req) 调用该接口，用于修改数字人(包括AIGC数字人)直播间。
 * @method Models\ModifyLiveAvatarScriptResponse ModifyLiveAvatarScript(Models\ModifyLiveAvatarScriptRequest $req) 调用该接口，用于修改数字人直播间话术。
 * @method Models\ModifyLiveCallbackTemplateResponse ModifyLiveCallbackTemplate(Models\ModifyLiveCallbackTemplateRequest $req) 修改回调模板。
 * @method Models\ModifyLiveDomainCertBindingsResponse ModifyLiveDomainCertBindings(Models\ModifyLiveDomainCertBindingsRequest $req) 批量绑定证书对应的播放域名，并更新启用状态。
新建自有证书将自动上传至腾讯云ssl。
 * @method Models\ModifyLiveDomainRefererResponse ModifyLiveDomainReferer(Models\ModifyLiveDomainRefererRequest $req) 设置直播域名 Referer 黑白名单。
由于 Referer 信息包含在 http 协议中，在开启配置后，播放协议为 rtmp 或 WebRTC 不会校验 Referer 配置，仍可正常播放。如需配置 Referer 鉴权建议使用 http-flv 或 http-hls 协议播放。
 * @method Models\ModifyLivePadTemplateResponse ModifyLivePadTemplate(Models\ModifyLivePadTemplateRequest $req) 修改直播垫片模板。
 * @method Models\ModifyLivePlayAuthKeyResponse ModifyLivePlayAuthKey(Models\ModifyLivePlayAuthKeyRequest $req) 修改播放鉴权key
 * @method Models\ModifyLivePlayDomainResponse ModifyLivePlayDomain(Models\ModifyLivePlayDomainRequest $req) 修改播放域名信息。
 * @method Models\ModifyLivePullStreamTaskResponse ModifyLivePullStreamTask(Models\ModifyLivePullStreamTaskRequest $req) 更新直播拉流任务。 
1. 不支持修改拉流源类型，如需更换，请创建新任务。
 * @method Models\ModifyLivePushAuthKeyResponse ModifyLivePushAuthKey(Models\ModifyLivePushAuthKeyRequest $req) 修改直播推流鉴权key
 * @method Models\ModifyLiveRecordTemplateResponse ModifyLiveRecordTemplate(Models\ModifyLiveRecordTemplateRequest $req) 修改录制模板配置。
 * @method Models\ModifyLiveSmartEraseTemplateResponse ModifyLiveSmartEraseTemplate(Models\ModifyLiveSmartEraseTemplateRequest $req) 修改直播智能擦除模板。
 * @method Models\ModifyLiveSnapshotTemplateResponse ModifyLiveSnapshotTemplate(Models\ModifyLiveSnapshotTemplateRequest $req) 修改截图模板配置。
 * @method Models\ModifyLiveStreamMonitorResponse ModifyLiveStreamMonitor(Models\ModifyLiveStreamMonitorRequest $req) 该接口用来修改直播流监播任务的配置。
 * @method Models\ModifyLiveTimeShiftTemplateResponse ModifyLiveTimeShiftTemplate(Models\ModifyLiveTimeShiftTemplateRequest $req) 修改直播时移模板。
 * @method Models\ModifyLiveTranscodeTemplateResponse ModifyLiveTranscodeTemplate(Models\ModifyLiveTranscodeTemplateRequest $req) 修改转码模板配置。
 * @method Models\ModifyOriginStreamInfoResponse ModifyOriginStreamInfo(Models\ModifyOriginStreamInfoRequest $req) 变更直播源站配置，支持直播源站格式。
 * @method Models\ModifyPullStreamConfigResponse ModifyPullStreamConfig(Models\ModifyPullStreamConfigRequest $req) 更新拉流配置。该接口为已下线接口，请使用新接口 ModifyLivePullStreamTask。
 * @method Models\ModifyPullStreamStatusResponse ModifyPullStreamStatus(Models\ModifyPullStreamStatusRequest $req) 修改直播拉流配置的状态。该接口已下线,请使用新接口 ModifyLivePullStreamTask。
 * @method Models\ModifySubtitleTemplateResponse ModifySubtitleTemplate(Models\ModifySubtitleTemplateRequest $req) 修改字幕模板。
 * @method Models\ReleaseCasterResponse ReleaseCaster(Models\ReleaseCasterRequest $req) 调用该接口，释放导播台实例，但保留所有的配置。
执行该接口，预监与主监画面停止，第三方推流停止。
点播文件与直播地址将停止展示，客户自行推到导播台的流需要手动停止。
 * @method Models\RestartLivePullStreamTaskResponse RestartLivePullStreamTask(Models\RestartLivePullStreamTaskRequest $req) 将正在运行的拉流转推任务进行重启。
注意：
1. 重启任务会造成推流中断。
2. 点播源任务的重启，会根据VodRefreshType决定是续播还是从头开始播。
 * @method Models\ResumeDelayLiveStreamResponse ResumeDelayLiveStream(Models\ResumeDelayLiveStreamRequest $req) 取消直播流设置的延时配置，恢复实时直播画面。
 * @method Models\ResumeLiveStreamResponse ResumeLiveStream(Models\ResumeLiveStreamRequest $req) 恢复某条流的推流。
 * @method Models\SendAvatarRealtimeCommandResponse SendAvatarRealtimeCommand(Models\SendAvatarRealtimeCommandRequest $req) 调用该接口，用于临时驱动数字人播报。
 * @method Models\SendAvatarRealtimeTextResponse SendAvatarRealtimeText(Models\SendAvatarRealtimeTextRequest $req) 调用该接口，用于临时驱动数字人播报。
 * @method Models\SendLiveCloudEffectResponse SendLiveCloudEffect(Models\SendLiveCloudEffectRequest $req) 使用该接口发送云端特效到线上正活跃的直播流，观众可在播放端看到特效从直播流画面中展示。
 * @method Models\SendTemporaryScriptToAvatarRoomResponse SendTemporaryScriptToAvatarRoom(Models\SendTemporaryScriptToAvatarRoomRequest $req) 调用该接口，用于临时驱动数字人播报。
 * @method Models\StartLiveAvatarRoomResponse StartLiveAvatarRoom(Models\StartLiveAvatarRoomRequest $req) 调用该接口，用于启动数字人（包括AIGC数字人）直播间。
 * @method Models\StartLivePadStreamResponse StartLivePadStream(Models\StartLivePadStreamRequest $req) 使用该接口将直播流开始切入垫片。
 * @method Models\StartLiveStreamMonitorResponse StartLiveStreamMonitor(Models\StartLiveStreamMonitorRequest $req) 该接口用来启动直播流监播任务。
 * @method Models\StartLiveSubtitleResponse StartLiveSubtitle(Models\StartLiveSubtitleRequest $req) 使用该接口启动直播字幕。
 * @method Models\StopAvatarEditingLiveResponse StopAvatarEditingLive(Models\StopAvatarEditingLiveRequest $req) 调用该接口，用于停止实时编辑。
 * @method Models\StopAvatarRealtimeSessionResponse StopAvatarRealtimeSession(Models\StopAvatarRealtimeSessionRequest $req) 调用该接口，用于停止数字人直播间。
 * @method Models\StopCasterPgmResponse StopCasterPgm(Models\StopCasterPgmRequest $req) 该接口用来停止导播台的主监输出。
停止主监后，对应的推流到腾讯云直播源站和推流到其他第三方平台均将会停止。
 * @method Models\StopCasterPvwResponse StopCasterPvw(Models\StopCasterPvwRequest $req) 该接口用来停止导播台的预监任务。
 * @method Models\StopLiveAvatarRoomResponse StopLiveAvatarRoom(Models\StopLiveAvatarRoomRequest $req) 调用该接口，用于停止数字人直播间。
 * @method Models\StopLivePadStreamResponse StopLivePadStream(Models\StopLivePadStreamRequest $req) 使用该接口将直播流停止切入垫片。
 * @method Models\StopLiveRecordResponse StopLiveRecord(Models\StopLiveRecordRequest $req) 说明：录制后的文件存放于点播平台。用户如需使用录制功能，需首先自行开通点播账号并确保账号可用。录制文件存放后，相关费用（含存储以及下行播放流量）按照点播平台计费方式收取，请参考对应文档。
 * @method Models\StopLiveStreamMonitorResponse StopLiveStreamMonitor(Models\StopLiveStreamMonitorRequest $req) 该接口用来停止直播流监播任务。
 * @method Models\StopLiveSubtitleResponse StopLiveSubtitle(Models\StopLiveSubtitleRequest $req) 使用该接口将停止直播字幕。
 * @method Models\StopRecordTaskResponse StopRecordTask(Models\StopRecordTaskRequest $req) 提前结束录制，中止运行中的录制任务并生成录制文件。任务被成功终止后，本次任务将不再启动。
 * @method Models\StopScreenshotTaskResponse StopScreenshotTask(Models\StopScreenshotTaskRequest $req) 提前结束截图，中止运行中的截图任务。任务被成功终止后，本次任务将不再启动。
 * @method Models\SwitchAvatarEditingSceneResponse SwitchAvatarEditingScene(Models\SwitchAvatarEditingSceneRequest $req) 调用该接口，用于切换实时编辑场景。
 * @method Models\SwitchAvatarRealtimePromptResponse SwitchAvatarRealtimePrompt(Models\SwitchAvatarRealtimePromptRequest $req) 调用该接口，用于临时驱动数字人播报。
 * @method Models\SwitchBackupStreamResponse SwitchBackupStream(Models\SwitchBackupStreamRequest $req) 调用该接口实现切换当前播放所使用的主备流。
 * @method Models\SwitchCasterToEmergencyResponse SwitchCasterToEmergency(Models\SwitchCasterToEmergencyRequest $req) 该接口用来将导播台切换到备播状态。
该接口使用时，主监任务需处于运行状态。
 * @method Models\UnBindLiveDomainCertResponse UnBindLiveDomainCert(Models\UnBindLiveDomainCertRequest $req) 解绑域名证书
 * @method Models\UpdateLiveWatermarkResponse UpdateLiveWatermark(Models\UpdateLiveWatermarkRequest $req) 更新水印。
 */

class LiveClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "live.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "live";

    /**
     * @var string
     */
    protected $version = "2018-08-01";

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
        $respClass = "TencentCloud"."\\".ucfirst("live")."\\"."V20180801\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
