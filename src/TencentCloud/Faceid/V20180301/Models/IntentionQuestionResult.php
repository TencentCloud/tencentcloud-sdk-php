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
namespace TencentCloud\Faceid\V20180301\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 意愿核身问答模式结果。
 *
 * @method integer getFinalResultDetailCode() 获取<p>意愿核身错误码。<br>-取值范围：<br>0: &quot;成功&quot;<br>-1: &quot;参数错误&quot;<br>-2: &quot;系统异常&quot;<br>-101: &quot;请保持人脸在框内&quot;<br>-102: &quot;检测到多张人脸&quot;<br>-103: &quot;人脸检测失败&quot;<br>-104: &quot;人脸检测不完整&quot;<br>-105: &quot;请勿遮挡眼睛&quot;<br>-106: &quot;请勿遮挡嘴巴&quot;<br>-107: &quot;请勿遮挡鼻子&quot;<br>-201: &quot;人脸比对相似度低&quot;<br>-202: &quot;人脸比对失败&quot;<br>-301: &quot;意愿核验不通过&quot;<br>-302: &quot;用户回答阶段未检测到张嘴动作&quot;<br>-303: &quot;在规定时间内未识别到用户的有效朗读语音，语音核验项未通过&quot;<br>-304: &quot;在规定时间内未识别到用户的点头动作，动作核验项未通过&quot;<br>-800: &quot;前端不兼容错误&quot;<br>-801: &quot;用户未授权摄像头和麦克风权限&quot;<br>-802: &quot;核验流程异常中断，请勿切屏或进行其他操作&quot;<br>-803: &quot;用户主动关闭链接 / 异常断开链接&quot;<br>-804: &quot;用户当前网络不稳定，请重试&quot;<br>-810: &quot;核身过程中与服务端的通信连接被非正常关闭，本次核身未完成&quot;<br>-811: &quot;与服务端建立或维持通信连接时发生错误，本次核身未能进行&quot;<br>-812: &quot;核身页面在初始化通信连接阶段发生异常，核身流程未能启动&quot;<br>-813: &quot;视频核身链路的通信通道初始化失败，核身流程未能启动&quot;<br>-814: &quot;视频核身链路的通信通道发生传输错误，本次核身中断&quot;<br>-815: &quot;视频核身链路的通信通道被非正常关闭，本次核身中断&quot;<br>-820: &quot;进入视频核身房间失败，未能建立音视频链路，本次核身未开始&quot;<br>-821: &quot;本地摄像头或麦克风采集与推流失败，核身所需音视频未能上传&quot;<br>-822: &quot;音视频服务请求失败或超时，本次核身中断&quot;<br>-823: &quot;核身会话中的对端已退出或会话被关闭，本次核身提前结束&quot;<br>-824: &quot;本地视频采集在核身过程中暂停或停止，核身画面中断&quot;<br>-830: &quot;音视频核身组件加载失败，核身页面不具备视频核身能力&quot;<br>-831: &quot;核身页面处理服务端下发消息时发生异常，核身流程未能继续&quot;<br>-910: &quot;发起视频录制后，录制未在规定时间内成功启动，本次核身未生成录制视频&quot;<br>-911: &quot;视频录制在进行中被中断，录制未完整结束，本次核身缺少完整的录制视频&quot;<br>-912: &quot;视频录制已完成，但在上传保存环节失败，录制文件未成功入库&quot;<br>-920: &quot;麦克风音频通道未在规定时间内建立成功，本次核身无法采集用户语音&quot;<br>-930: &quot;语音识别服务未能启动，本次核身的语音核验环节未开始执行&quot;<br>-931: &quot;语音识别过程中出现异常，未能得到有效的语音识别结果&quot;<br>-950: &quot;动作核验流程初始化失败，本次核身未进入动作校验环节&quot;<br>-998: &quot;系统数据异常&quot;<br>-999: &quot;系统未知错误，请联系人工核实&quot;</p><ul><li>若在人脸核身过程失败、未进入意愿确认过程，则该参数返回为空，请参考人脸核身错误码结果（DetectInfoText.ErrCode)</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFinalResultDetailCode(integer $FinalResultDetailCode) 设置<p>意愿核身错误码。<br>-取值范围：<br>0: &quot;成功&quot;<br>-1: &quot;参数错误&quot;<br>-2: &quot;系统异常&quot;<br>-101: &quot;请保持人脸在框内&quot;<br>-102: &quot;检测到多张人脸&quot;<br>-103: &quot;人脸检测失败&quot;<br>-104: &quot;人脸检测不完整&quot;<br>-105: &quot;请勿遮挡眼睛&quot;<br>-106: &quot;请勿遮挡嘴巴&quot;<br>-107: &quot;请勿遮挡鼻子&quot;<br>-201: &quot;人脸比对相似度低&quot;<br>-202: &quot;人脸比对失败&quot;<br>-301: &quot;意愿核验不通过&quot;<br>-302: &quot;用户回答阶段未检测到张嘴动作&quot;<br>-303: &quot;在规定时间内未识别到用户的有效朗读语音，语音核验项未通过&quot;<br>-304: &quot;在规定时间内未识别到用户的点头动作，动作核验项未通过&quot;<br>-800: &quot;前端不兼容错误&quot;<br>-801: &quot;用户未授权摄像头和麦克风权限&quot;<br>-802: &quot;核验流程异常中断，请勿切屏或进行其他操作&quot;<br>-803: &quot;用户主动关闭链接 / 异常断开链接&quot;<br>-804: &quot;用户当前网络不稳定，请重试&quot;<br>-810: &quot;核身过程中与服务端的通信连接被非正常关闭，本次核身未完成&quot;<br>-811: &quot;与服务端建立或维持通信连接时发生错误，本次核身未能进行&quot;<br>-812: &quot;核身页面在初始化通信连接阶段发生异常，核身流程未能启动&quot;<br>-813: &quot;视频核身链路的通信通道初始化失败，核身流程未能启动&quot;<br>-814: &quot;视频核身链路的通信通道发生传输错误，本次核身中断&quot;<br>-815: &quot;视频核身链路的通信通道被非正常关闭，本次核身中断&quot;<br>-820: &quot;进入视频核身房间失败，未能建立音视频链路，本次核身未开始&quot;<br>-821: &quot;本地摄像头或麦克风采集与推流失败，核身所需音视频未能上传&quot;<br>-822: &quot;音视频服务请求失败或超时，本次核身中断&quot;<br>-823: &quot;核身会话中的对端已退出或会话被关闭，本次核身提前结束&quot;<br>-824: &quot;本地视频采集在核身过程中暂停或停止，核身画面中断&quot;<br>-830: &quot;音视频核身组件加载失败，核身页面不具备视频核身能力&quot;<br>-831: &quot;核身页面处理服务端下发消息时发生异常，核身流程未能继续&quot;<br>-910: &quot;发起视频录制后，录制未在规定时间内成功启动，本次核身未生成录制视频&quot;<br>-911: &quot;视频录制在进行中被中断，录制未完整结束，本次核身缺少完整的录制视频&quot;<br>-912: &quot;视频录制已完成，但在上传保存环节失败，录制文件未成功入库&quot;<br>-920: &quot;麦克风音频通道未在规定时间内建立成功，本次核身无法采集用户语音&quot;<br>-930: &quot;语音识别服务未能启动，本次核身的语音核验环节未开始执行&quot;<br>-931: &quot;语音识别过程中出现异常，未能得到有效的语音识别结果&quot;<br>-950: &quot;动作核验流程初始化失败，本次核身未进入动作校验环节&quot;<br>-998: &quot;系统数据异常&quot;<br>-999: &quot;系统未知错误，请联系人工核实&quot;</p><ul><li>若在人脸核身过程失败、未进入意愿确认过程，则该参数返回为空，请参考人脸核身错误码结果（DetectInfoText.ErrCode)</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFinalResultMessage() 获取<p>意愿核身错误信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFinalResultMessage(string $FinalResultMessage) 设置<p>意愿核身错误信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getVideo() 获取<p>视频base64。</p><ul><li>其中包含全程问题和回答音频，mp4格式。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVideo(string $Video) 设置<p>视频base64。</p><ul><li>其中包含全程问题和回答音频，mp4格式。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getScreenShot() 获取<p>屏幕截图base64列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScreenShot(array $ScreenShot) 设置<p>屏幕截图base64列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getResultCode() 获取<p>和答案匹配结果列表。</p><ul><li>取值范围（0：成功；-1：不匹配）</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResultCode(array $ResultCode) 设置<p>和答案匹配结果列表。</p><ul><li>取值范围（0：成功；-1：不匹配）</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAsrResult() 获取<p>回答问题语音识别结果列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAsrResult(array $AsrResult) 设置<p>回答问题语音识别结果列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAudios() 获取<p>答案录音音频。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAudios(array $Audios) 设置<p>答案录音音频。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFinalResultCode() 获取<p>意愿核身最终结果。</p><ul><li>取值范围：<br>0：认证通过。<br>-1：认证未通过。<br>-2：浏览器内核不兼容，无法进行意愿校验。</li><li>建议使用“FinalResultDetailCode”参数获取详细的错误码信息。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFinalResultCode(string $FinalResultCode) 设置<p>意愿核身最终结果。</p><ul><li>取值范围：<br>0：认证通过。<br>-1：认证未通过。<br>-2：浏览器内核不兼容，无法进行意愿校验。</li><li>建议使用“FinalResultDetailCode”参数获取详细的错误码信息。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
 */
class IntentionQuestionResult extends AbstractModel
{
    /**
     * @var integer <p>意愿核身错误码。<br>-取值范围：<br>0: &quot;成功&quot;<br>-1: &quot;参数错误&quot;<br>-2: &quot;系统异常&quot;<br>-101: &quot;请保持人脸在框内&quot;<br>-102: &quot;检测到多张人脸&quot;<br>-103: &quot;人脸检测失败&quot;<br>-104: &quot;人脸检测不完整&quot;<br>-105: &quot;请勿遮挡眼睛&quot;<br>-106: &quot;请勿遮挡嘴巴&quot;<br>-107: &quot;请勿遮挡鼻子&quot;<br>-201: &quot;人脸比对相似度低&quot;<br>-202: &quot;人脸比对失败&quot;<br>-301: &quot;意愿核验不通过&quot;<br>-302: &quot;用户回答阶段未检测到张嘴动作&quot;<br>-303: &quot;在规定时间内未识别到用户的有效朗读语音，语音核验项未通过&quot;<br>-304: &quot;在规定时间内未识别到用户的点头动作，动作核验项未通过&quot;<br>-800: &quot;前端不兼容错误&quot;<br>-801: &quot;用户未授权摄像头和麦克风权限&quot;<br>-802: &quot;核验流程异常中断，请勿切屏或进行其他操作&quot;<br>-803: &quot;用户主动关闭链接 / 异常断开链接&quot;<br>-804: &quot;用户当前网络不稳定，请重试&quot;<br>-810: &quot;核身过程中与服务端的通信连接被非正常关闭，本次核身未完成&quot;<br>-811: &quot;与服务端建立或维持通信连接时发生错误，本次核身未能进行&quot;<br>-812: &quot;核身页面在初始化通信连接阶段发生异常，核身流程未能启动&quot;<br>-813: &quot;视频核身链路的通信通道初始化失败，核身流程未能启动&quot;<br>-814: &quot;视频核身链路的通信通道发生传输错误，本次核身中断&quot;<br>-815: &quot;视频核身链路的通信通道被非正常关闭，本次核身中断&quot;<br>-820: &quot;进入视频核身房间失败，未能建立音视频链路，本次核身未开始&quot;<br>-821: &quot;本地摄像头或麦克风采集与推流失败，核身所需音视频未能上传&quot;<br>-822: &quot;音视频服务请求失败或超时，本次核身中断&quot;<br>-823: &quot;核身会话中的对端已退出或会话被关闭，本次核身提前结束&quot;<br>-824: &quot;本地视频采集在核身过程中暂停或停止，核身画面中断&quot;<br>-830: &quot;音视频核身组件加载失败，核身页面不具备视频核身能力&quot;<br>-831: &quot;核身页面处理服务端下发消息时发生异常，核身流程未能继续&quot;<br>-910: &quot;发起视频录制后，录制未在规定时间内成功启动，本次核身未生成录制视频&quot;<br>-911: &quot;视频录制在进行中被中断，录制未完整结束，本次核身缺少完整的录制视频&quot;<br>-912: &quot;视频录制已完成，但在上传保存环节失败，录制文件未成功入库&quot;<br>-920: &quot;麦克风音频通道未在规定时间内建立成功，本次核身无法采集用户语音&quot;<br>-930: &quot;语音识别服务未能启动，本次核身的语音核验环节未开始执行&quot;<br>-931: &quot;语音识别过程中出现异常，未能得到有效的语音识别结果&quot;<br>-950: &quot;动作核验流程初始化失败，本次核身未进入动作校验环节&quot;<br>-998: &quot;系统数据异常&quot;<br>-999: &quot;系统未知错误，请联系人工核实&quot;</p><ul><li>若在人脸核身过程失败、未进入意愿确认过程，则该参数返回为空，请参考人脸核身错误码结果（DetectInfoText.ErrCode)</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FinalResultDetailCode;

    /**
     * @var string <p>意愿核身错误信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FinalResultMessage;

    /**
     * @var string <p>视频base64。</p><ul><li>其中包含全程问题和回答音频，mp4格式。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Video;

    /**
     * @var array <p>屏幕截图base64列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ScreenShot;

    /**
     * @var array <p>和答案匹配结果列表。</p><ul><li>取值范围（0：成功；-1：不匹配）</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResultCode;

    /**
     * @var array <p>回答问题语音识别结果列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AsrResult;

    /**
     * @var array <p>答案录音音频。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Audios;

    /**
     * @var string <p>意愿核身最终结果。</p><ul><li>取值范围：<br>0：认证通过。<br>-1：认证未通过。<br>-2：浏览器内核不兼容，无法进行意愿校验。</li><li>建议使用“FinalResultDetailCode”参数获取详细的错误码信息。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FinalResultCode;

    /**
     * @param integer $FinalResultDetailCode <p>意愿核身错误码。<br>-取值范围：<br>0: &quot;成功&quot;<br>-1: &quot;参数错误&quot;<br>-2: &quot;系统异常&quot;<br>-101: &quot;请保持人脸在框内&quot;<br>-102: &quot;检测到多张人脸&quot;<br>-103: &quot;人脸检测失败&quot;<br>-104: &quot;人脸检测不完整&quot;<br>-105: &quot;请勿遮挡眼睛&quot;<br>-106: &quot;请勿遮挡嘴巴&quot;<br>-107: &quot;请勿遮挡鼻子&quot;<br>-201: &quot;人脸比对相似度低&quot;<br>-202: &quot;人脸比对失败&quot;<br>-301: &quot;意愿核验不通过&quot;<br>-302: &quot;用户回答阶段未检测到张嘴动作&quot;<br>-303: &quot;在规定时间内未识别到用户的有效朗读语音，语音核验项未通过&quot;<br>-304: &quot;在规定时间内未识别到用户的点头动作，动作核验项未通过&quot;<br>-800: &quot;前端不兼容错误&quot;<br>-801: &quot;用户未授权摄像头和麦克风权限&quot;<br>-802: &quot;核验流程异常中断，请勿切屏或进行其他操作&quot;<br>-803: &quot;用户主动关闭链接 / 异常断开链接&quot;<br>-804: &quot;用户当前网络不稳定，请重试&quot;<br>-810: &quot;核身过程中与服务端的通信连接被非正常关闭，本次核身未完成&quot;<br>-811: &quot;与服务端建立或维持通信连接时发生错误，本次核身未能进行&quot;<br>-812: &quot;核身页面在初始化通信连接阶段发生异常，核身流程未能启动&quot;<br>-813: &quot;视频核身链路的通信通道初始化失败，核身流程未能启动&quot;<br>-814: &quot;视频核身链路的通信通道发生传输错误，本次核身中断&quot;<br>-815: &quot;视频核身链路的通信通道被非正常关闭，本次核身中断&quot;<br>-820: &quot;进入视频核身房间失败，未能建立音视频链路，本次核身未开始&quot;<br>-821: &quot;本地摄像头或麦克风采集与推流失败，核身所需音视频未能上传&quot;<br>-822: &quot;音视频服务请求失败或超时，本次核身中断&quot;<br>-823: &quot;核身会话中的对端已退出或会话被关闭，本次核身提前结束&quot;<br>-824: &quot;本地视频采集在核身过程中暂停或停止，核身画面中断&quot;<br>-830: &quot;音视频核身组件加载失败，核身页面不具备视频核身能力&quot;<br>-831: &quot;核身页面处理服务端下发消息时发生异常，核身流程未能继续&quot;<br>-910: &quot;发起视频录制后，录制未在规定时间内成功启动，本次核身未生成录制视频&quot;<br>-911: &quot;视频录制在进行中被中断，录制未完整结束，本次核身缺少完整的录制视频&quot;<br>-912: &quot;视频录制已完成，但在上传保存环节失败，录制文件未成功入库&quot;<br>-920: &quot;麦克风音频通道未在规定时间内建立成功，本次核身无法采集用户语音&quot;<br>-930: &quot;语音识别服务未能启动，本次核身的语音核验环节未开始执行&quot;<br>-931: &quot;语音识别过程中出现异常，未能得到有效的语音识别结果&quot;<br>-950: &quot;动作核验流程初始化失败，本次核身未进入动作校验环节&quot;<br>-998: &quot;系统数据异常&quot;<br>-999: &quot;系统未知错误，请联系人工核实&quot;</p><ul><li>若在人脸核身过程失败、未进入意愿确认过程，则该参数返回为空，请参考人脸核身错误码结果（DetectInfoText.ErrCode)</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FinalResultMessage <p>意愿核身错误信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Video <p>视频base64。</p><ul><li>其中包含全程问题和回答音频，mp4格式。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ScreenShot <p>屏幕截图base64列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ResultCode <p>和答案匹配结果列表。</p><ul><li>取值范围（0：成功；-1：不匹配）</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $AsrResult <p>回答问题语音识别结果列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Audios <p>答案录音音频。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FinalResultCode <p>意愿核身最终结果。</p><ul><li>取值范围：<br>0：认证通过。<br>-1：认证未通过。<br>-2：浏览器内核不兼容，无法进行意愿校验。</li><li>建议使用“FinalResultDetailCode”参数获取详细的错误码信息。</li></ul>
注意：此字段可能返回 null，表示取不到有效值。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("FinalResultDetailCode",$param) and $param["FinalResultDetailCode"] !== null) {
            $this->FinalResultDetailCode = $param["FinalResultDetailCode"];
        }

        if (array_key_exists("FinalResultMessage",$param) and $param["FinalResultMessage"] !== null) {
            $this->FinalResultMessage = $param["FinalResultMessage"];
        }

        if (array_key_exists("Video",$param) and $param["Video"] !== null) {
            $this->Video = $param["Video"];
        }

        if (array_key_exists("ScreenShot",$param) and $param["ScreenShot"] !== null) {
            $this->ScreenShot = $param["ScreenShot"];
        }

        if (array_key_exists("ResultCode",$param) and $param["ResultCode"] !== null) {
            $this->ResultCode = $param["ResultCode"];
        }

        if (array_key_exists("AsrResult",$param) and $param["AsrResult"] !== null) {
            $this->AsrResult = $param["AsrResult"];
        }

        if (array_key_exists("Audios",$param) and $param["Audios"] !== null) {
            $this->Audios = $param["Audios"];
        }

        if (array_key_exists("FinalResultCode",$param) and $param["FinalResultCode"] !== null) {
            $this->FinalResultCode = $param["FinalResultCode"];
        }
    }
}
