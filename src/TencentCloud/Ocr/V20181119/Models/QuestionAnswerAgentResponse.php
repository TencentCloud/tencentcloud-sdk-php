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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * QuestionAnswerAgent返回参数结构体
 *
 * @method string getEventType() 获取<p>事件类型</p><p>枚举值：</p><ul><li>Progress： 处理</li><li>ImagePreprocess： 图像切边增强</li><li>QuestionMarking： 试题批改</li></ul>
 * @method void setEventType(string $EventType) 设置<p>事件类型</p><p>枚举值：</p><ul><li>Progress： 处理</li><li>ImagePreprocess： 图像切边增强</li><li>QuestionMarking： 试题批改</li></ul>
 * @method string getEventIndex() 获取<p>从 0 递增，用于判断丢帧 / 乱序</p><p>枚举值：</p><ul><li>1： 事件处理顺序1</li><li>2： 事件处理顺序2</li></ul>
 * @method void setEventIndex(string $EventIndex) 设置<p>从 0 递增，用于判断丢帧 / 乱序</p><p>枚举值：</p><ul><li>1： 事件处理顺序1</li><li>2： 事件处理顺序2</li></ul>
 * @method string getStage() 获取<p>标记当前处理的子阶段</p><p>枚举值：</p><ul><li>ImagePreprocess： 图像切题增强</li><li>Grading： 试题批改</li></ul>
 * @method void setStage(string $Stage) 设置<p>标记当前处理的子阶段</p><p>枚举值：</p><ul><li>ImagePreprocess： 图像切题增强</li><li>Grading： 试题批改</li></ul>
 * @method string getStatus() 获取<p>任务状态</p><p>枚举值：</p><ul><li>Start： 开始</li><li>Complete： 完成</li><li>End： 结束</li></ul>
 * @method void setStatus(string $Status) 设置<p>任务状态</p><p>枚举值：</p><ul><li>Start： 开始</li><li>Complete： 完成</li><li>End： 结束</li></ul>
 * @method string getDurationMs() 获取<p>耗时(ms)</p><p>枚举值：</p><ul><li>852： 耗时852ms</li></ul>
 * @method void setDurationMs(string $DurationMs) 设置<p>耗时(ms)</p><p>枚举值：</p><ul><li>852： 耗时852ms</li></ul>
 * @method string getImageUrl() 获取<p>图片/PDF的 Url 地址。</p><p>枚举值：</p><ul><li>https://ocr-demo-1254418846.cos.ap-guangzhou.myqcloud.com/general/GeneralAccurateOCR/GeneralAccurateOCR1.jpg： 图片/PDF的 Url 地址</li></ul>
 * @method void setImageUrl(string $ImageUrl) 设置<p>图片/PDF的 Url 地址。</p><p>枚举值：</p><ul><li>https://ocr-demo-1254418846.cos.ap-guangzhou.myqcloud.com/general/GeneralAccurateOCR/GeneralAccurateOCR1.jpg： 图片/PDF的 Url 地址</li></ul>
 * @method string getMethod() 获取<p>方法名称</p><p>枚举值：</p><ul><li>CropEnhance： 图像切边增强</li></ul>
 * @method void setMethod(string $Method) 设置<p>方法名称</p><p>枚举值：</p><ul><li>CropEnhance： 图像切边增强</li></ul>
 * @method string getWidth() 获取<p>预处理后图片宽度</p>
 * @method void setWidth(string $Width) 设置<p>预处理后图片宽度</p>
 * @method string getHeight() 获取<p>预处理后图片高度</p>
 * @method void setHeight(string $Height) 设置<p>预处理后图片高度</p>
 * @method string getOrgWidth() 获取<p>输入图片宽度</p>
 * @method void setOrgWidth(string $OrgWidth) 设置<p>输入图片宽度</p>
 * @method string getOrgHeight() 获取<p>输入图片高度</p>
 * @method void setOrgHeight(string $OrgHeight) 设置<p>输入图片高度</p>
 * @method string getAngle() 获取<p>旋转角度</p>
 * @method void setAngle(string $Angle) 设置<p>旋转角度</p>
 * @method string getSucceeded() 获取<p>是否成功执行</p><p>枚举值：</p><ul><li>true： 成功</li></ul>
 * @method void setSucceeded(string $Succeeded) 设置<p>是否成功执行</p><p>枚举值：</p><ul><li>true： 成功</li></ul>
 * @method QuestionInfo getQuestionInfo() 获取<p>切题详情</p>
 * @method void setQuestionInfo(QuestionInfo $QuestionInfo) 设置<p>切题详情</p>
 * @method string getTimestamp() 获取<p>时间戳（毫秒，UTC）</p><p>枚举值：</p><ul><li>1796283137005： 北京时间（UTC+8）：<strong>2026‑11‑02 11:32:17</strong></li></ul>
 * @method void setTimestamp(string $Timestamp) 设置<p>时间戳（毫秒，UTC）</p><p>枚举值：</p><ul><li>1796283137005： 北京时间（UTC+8）：<strong>2026‑11‑02 11:32:17</strong></li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
 */
class QuestionAnswerAgentResponse extends AbstractModel
{
    /**
     * @var string <p>事件类型</p><p>枚举值：</p><ul><li>Progress： 处理</li><li>ImagePreprocess： 图像切边增强</li><li>QuestionMarking： 试题批改</li></ul>
     */
    public $EventType;

    /**
     * @var string <p>从 0 递增，用于判断丢帧 / 乱序</p><p>枚举值：</p><ul><li>1： 事件处理顺序1</li><li>2： 事件处理顺序2</li></ul>
     */
    public $EventIndex;

    /**
     * @var string <p>标记当前处理的子阶段</p><p>枚举值：</p><ul><li>ImagePreprocess： 图像切题增强</li><li>Grading： 试题批改</li></ul>
     */
    public $Stage;

    /**
     * @var string <p>任务状态</p><p>枚举值：</p><ul><li>Start： 开始</li><li>Complete： 完成</li><li>End： 结束</li></ul>
     */
    public $Status;

    /**
     * @var string <p>耗时(ms)</p><p>枚举值：</p><ul><li>852： 耗时852ms</li></ul>
     */
    public $DurationMs;

    /**
     * @var string <p>图片/PDF的 Url 地址。</p><p>枚举值：</p><ul><li>https://ocr-demo-1254418846.cos.ap-guangzhou.myqcloud.com/general/GeneralAccurateOCR/GeneralAccurateOCR1.jpg： 图片/PDF的 Url 地址</li></ul>
     */
    public $ImageUrl;

    /**
     * @var string <p>方法名称</p><p>枚举值：</p><ul><li>CropEnhance： 图像切边增强</li></ul>
     */
    public $Method;

    /**
     * @var string <p>预处理后图片宽度</p>
     */
    public $Width;

    /**
     * @var string <p>预处理后图片高度</p>
     */
    public $Height;

    /**
     * @var string <p>输入图片宽度</p>
     */
    public $OrgWidth;

    /**
     * @var string <p>输入图片高度</p>
     */
    public $OrgHeight;

    /**
     * @var string <p>旋转角度</p>
     */
    public $Angle;

    /**
     * @var string <p>是否成功执行</p><p>枚举值：</p><ul><li>true： 成功</li></ul>
     */
    public $Succeeded;

    /**
     * @var QuestionInfo <p>切题详情</p>
     */
    public $QuestionInfo;

    /**
     * @var string <p>时间戳（毫秒，UTC）</p><p>枚举值：</p><ul><li>1796283137005： 北京时间（UTC+8）：<strong>2026‑11‑02 11:32:17</strong></li></ul>
     */
    public $Timestamp;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
     */
    public $RequestId;

    /**
     * @param string $EventType <p>事件类型</p><p>枚举值：</p><ul><li>Progress： 处理</li><li>ImagePreprocess： 图像切边增强</li><li>QuestionMarking： 试题批改</li></ul>
     * @param string $EventIndex <p>从 0 递增，用于判断丢帧 / 乱序</p><p>枚举值：</p><ul><li>1： 事件处理顺序1</li><li>2： 事件处理顺序2</li></ul>
     * @param string $Stage <p>标记当前处理的子阶段</p><p>枚举值：</p><ul><li>ImagePreprocess： 图像切题增强</li><li>Grading： 试题批改</li></ul>
     * @param string $Status <p>任务状态</p><p>枚举值：</p><ul><li>Start： 开始</li><li>Complete： 完成</li><li>End： 结束</li></ul>
     * @param string $DurationMs <p>耗时(ms)</p><p>枚举值：</p><ul><li>852： 耗时852ms</li></ul>
     * @param string $ImageUrl <p>图片/PDF的 Url 地址。</p><p>枚举值：</p><ul><li>https://ocr-demo-1254418846.cos.ap-guangzhou.myqcloud.com/general/GeneralAccurateOCR/GeneralAccurateOCR1.jpg： 图片/PDF的 Url 地址</li></ul>
     * @param string $Method <p>方法名称</p><p>枚举值：</p><ul><li>CropEnhance： 图像切边增强</li></ul>
     * @param string $Width <p>预处理后图片宽度</p>
     * @param string $Height <p>预处理后图片高度</p>
     * @param string $OrgWidth <p>输入图片宽度</p>
     * @param string $OrgHeight <p>输入图片高度</p>
     * @param string $Angle <p>旋转角度</p>
     * @param string $Succeeded <p>是否成功执行</p><p>枚举值：</p><ul><li>true： 成功</li></ul>
     * @param QuestionInfo $QuestionInfo <p>切题详情</p>
     * @param string $Timestamp <p>时间戳（毫秒，UTC）</p><p>枚举值：</p><ul><li>1796283137005： 北京时间（UTC+8）：<strong>2026‑11‑02 11:32:17</strong></li></ul>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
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
        if (array_key_exists("EventType",$param) and $param["EventType"] !== null) {
            $this->EventType = $param["EventType"];
        }

        if (array_key_exists("EventIndex",$param) and $param["EventIndex"] !== null) {
            $this->EventIndex = $param["EventIndex"];
        }

        if (array_key_exists("Stage",$param) and $param["Stage"] !== null) {
            $this->Stage = $param["Stage"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("DurationMs",$param) and $param["DurationMs"] !== null) {
            $this->DurationMs = $param["DurationMs"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("Method",$param) and $param["Method"] !== null) {
            $this->Method = $param["Method"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("OrgWidth",$param) and $param["OrgWidth"] !== null) {
            $this->OrgWidth = $param["OrgWidth"];
        }

        if (array_key_exists("OrgHeight",$param) and $param["OrgHeight"] !== null) {
            $this->OrgHeight = $param["OrgHeight"];
        }

        if (array_key_exists("Angle",$param) and $param["Angle"] !== null) {
            $this->Angle = $param["Angle"];
        }

        if (array_key_exists("Succeeded",$param) and $param["Succeeded"] !== null) {
            $this->Succeeded = $param["Succeeded"];
        }

        if (array_key_exists("QuestionInfo",$param) and $param["QuestionInfo"] !== null) {
            $this->QuestionInfo = new QuestionInfo();
            $this->QuestionInfo->deserialize($param["QuestionInfo"]);
        }

        if (array_key_exists("Timestamp",$param) and $param["Timestamp"] !== null) {
            $this->Timestamp = $param["Timestamp"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
