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
namespace TencentCloud\Ams\V20201229\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAudioModerationSyncTask返回参数结构体
 *
 * @method string getDataId() 获取<p>请求接口时传入的数据标识</p>
 * @method void setDataId(string $DataId) 设置<p>请求接口时传入的数据标识</p>
 * @method string getName() 获取<p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method void setName(string $Name) 设置<p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method string getBizType() 获取<p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
 * @method void setBizType(string $BizType) 设置<p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
 * @method string getSuggestion() 获取<p>智能审核服务对于内容违规类型的等级，可选值：<br>Pass 建议通过；<br>Review 建议复审；<br>Block 建议屏蔽；</p>
 * @method void setSuggestion(string $Suggestion) 设置<p>智能审核服务对于内容违规类型的等级，可选值：<br>Pass 建议通过；<br>Review 建议复审；<br>Block 建议屏蔽；</p>
 * @method string getLabel() 获取<p>智能审核服务对于内容违规类型的判断，详见返回值列表<br>如：Label：Porn（色情）；</p>
 * @method void setLabel(string $Label) 设置<p>智能审核服务对于内容违规类型的判断，详见返回值列表<br>如：Label：Porn（色情）；</p>
 * @method string getAsrText() 获取<p>音频文本，备注：这里的文本最大只返回前1000个字符</p>
 * @method void setAsrText(string $AsrText) 设置<p>音频文本，备注：这里的文本最大只返回前1000个字符</p>
 * @method array getTextResults() 获取<p>音频中对话内容审核结果；</p>
 * @method void setTextResults(array $TextResults) 设置<p>音频中对话内容审核结果；</p>
 * @method array getMoanResults() 获取<p>音频中低俗内容审核结果；</p>
 * @method void setMoanResults(array $MoanResults) 设置<p>音频中低俗内容审核结果；</p>
 * @method string getSubLabel() 获取<p>该字段用于返回当前标签（Lable）下的二级标签。</p>
 * @method void setSubLabel(string $SubLabel) 设置<p>该字段用于返回当前标签（Lable）下的二级标签。</p>
 * @method array getLanguageResults() 获取<p>该字段用于返回音频小语种检测的详细审核结果。具体结果内容请参见AudioResultDetailLanguageResult数据结构的细节描述。</p>
 * @method void setLanguageResults(array $LanguageResults) 设置<p>该字段用于返回音频小语种检测的详细审核结果。具体结果内容请参见AudioResultDetailLanguageResult数据结构的细节描述。</p>
 * @method array getSpeakerResults() 获取<p>音频中说话人识别返回结果；</p>
 * @method void setSpeakerResults(array $SpeakerResults) 设置<p>音频中说话人识别返回结果；</p>
 * @method array getRecognitionResults() 获取<p>识别类标签结果信息列表</p>
 * @method void setRecognitionResults(array $RecognitionResults) 设置<p>识别类标签结果信息列表</p>
 * @method string getDuration() 获取<p>识别音频时长，单位为毫秒；</p>
 * @method void setDuration(string $Duration) 设置<p>识别音频时长，单位为毫秒；</p>
 * @method integer getHitFlag() 获取<p>是否命中(0:否, 1: 是)</p>
 * @method void setHitFlag(integer $HitFlag) 设置<p>是否命中(0:否, 1: 是)</p>
 * @method integer getScore() 获取<p>得分</p>
 * @method void setScore(integer $Score) 设置<p>得分</p>
 * @method string getSubTag() 获取<p>三级标签</p>
 * @method void setSubTag(string $SubTag) 设置<p>三级标签</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateAudioModerationSyncTaskResponse extends AbstractModel
{
    /**
     * @var string <p>请求接口时传入的数据标识</p>
     */
    public $DataId;

    /**
     * @var string <p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     */
    public $Name;

    /**
     * @var string <p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
     */
    public $BizType;

    /**
     * @var string <p>智能审核服务对于内容违规类型的等级，可选值：<br>Pass 建议通过；<br>Review 建议复审；<br>Block 建议屏蔽；</p>
     */
    public $Suggestion;

    /**
     * @var string <p>智能审核服务对于内容违规类型的判断，详见返回值列表<br>如：Label：Porn（色情）；</p>
     */
    public $Label;

    /**
     * @var string <p>音频文本，备注：这里的文本最大只返回前1000个字符</p>
     */
    public $AsrText;

    /**
     * @var array <p>音频中对话内容审核结果；</p>
     */
    public $TextResults;

    /**
     * @var array <p>音频中低俗内容审核结果；</p>
     */
    public $MoanResults;

    /**
     * @var string <p>该字段用于返回当前标签（Lable）下的二级标签。</p>
     */
    public $SubLabel;

    /**
     * @var array <p>该字段用于返回音频小语种检测的详细审核结果。具体结果内容请参见AudioResultDetailLanguageResult数据结构的细节描述。</p>
     */
    public $LanguageResults;

    /**
     * @var array <p>音频中说话人识别返回结果；</p>
     */
    public $SpeakerResults;

    /**
     * @var array <p>识别类标签结果信息列表</p>
     */
    public $RecognitionResults;

    /**
     * @var string <p>识别音频时长，单位为毫秒；</p>
     */
    public $Duration;

    /**
     * @var integer <p>是否命中(0:否, 1: 是)</p>
     */
    public $HitFlag;

    /**
     * @var integer <p>得分</p>
     */
    public $Score;

    /**
     * @var string <p>三级标签</p>
     */
    public $SubTag;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $DataId <p>请求接口时传入的数据标识</p>
     * @param string $Name <p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     * @param string $BizType <p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
     * @param string $Suggestion <p>智能审核服务对于内容违规类型的等级，可选值：<br>Pass 建议通过；<br>Review 建议复审；<br>Block 建议屏蔽；</p>
     * @param string $Label <p>智能审核服务对于内容违规类型的判断，详见返回值列表<br>如：Label：Porn（色情）；</p>
     * @param string $AsrText <p>音频文本，备注：这里的文本最大只返回前1000个字符</p>
     * @param array $TextResults <p>音频中对话内容审核结果；</p>
     * @param array $MoanResults <p>音频中低俗内容审核结果；</p>
     * @param string $SubLabel <p>该字段用于返回当前标签（Lable）下的二级标签。</p>
     * @param array $LanguageResults <p>该字段用于返回音频小语种检测的详细审核结果。具体结果内容请参见AudioResultDetailLanguageResult数据结构的细节描述。</p>
     * @param array $SpeakerResults <p>音频中说话人识别返回结果；</p>
     * @param array $RecognitionResults <p>识别类标签结果信息列表</p>
     * @param string $Duration <p>识别音频时长，单位为毫秒；</p>
     * @param integer $HitFlag <p>是否命中(0:否, 1: 是)</p>
     * @param integer $Score <p>得分</p>
     * @param string $SubTag <p>三级标签</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("DataId",$param) and $param["DataId"] !== null) {
            $this->DataId = $param["DataId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("BizType",$param) and $param["BizType"] !== null) {
            $this->BizType = $param["BizType"];
        }

        if (array_key_exists("Suggestion",$param) and $param["Suggestion"] !== null) {
            $this->Suggestion = $param["Suggestion"];
        }

        if (array_key_exists("Label",$param) and $param["Label"] !== null) {
            $this->Label = $param["Label"];
        }

        if (array_key_exists("AsrText",$param) and $param["AsrText"] !== null) {
            $this->AsrText = $param["AsrText"];
        }

        if (array_key_exists("TextResults",$param) and $param["TextResults"] !== null) {
            $this->TextResults = [];
            foreach ($param["TextResults"] as $key => $value){
                $obj = new TextResult();
                $obj->deserialize($value);
                array_push($this->TextResults, $obj);
            }
        }

        if (array_key_exists("MoanResults",$param) and $param["MoanResults"] !== null) {
            $this->MoanResults = [];
            foreach ($param["MoanResults"] as $key => $value){
                $obj = new MoanResult();
                $obj->deserialize($value);
                array_push($this->MoanResults, $obj);
            }
        }

        if (array_key_exists("SubLabel",$param) and $param["SubLabel"] !== null) {
            $this->SubLabel = $param["SubLabel"];
        }

        if (array_key_exists("LanguageResults",$param) and $param["LanguageResults"] !== null) {
            $this->LanguageResults = [];
            foreach ($param["LanguageResults"] as $key => $value){
                $obj = new AudioResultDetailLanguageResult();
                $obj->deserialize($value);
                array_push($this->LanguageResults, $obj);
            }
        }

        if (array_key_exists("SpeakerResults",$param) and $param["SpeakerResults"] !== null) {
            $this->SpeakerResults = [];
            foreach ($param["SpeakerResults"] as $key => $value){
                $obj = new AudioResultDetailSpeakerResult();
                $obj->deserialize($value);
                array_push($this->SpeakerResults, $obj);
            }
        }

        if (array_key_exists("RecognitionResults",$param) and $param["RecognitionResults"] !== null) {
            $this->RecognitionResults = [];
            foreach ($param["RecognitionResults"] as $key => $value){
                $obj = new RecognitionResult();
                $obj->deserialize($value);
                array_push($this->RecognitionResults, $obj);
            }
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = $param["Duration"];
        }

        if (array_key_exists("HitFlag",$param) and $param["HitFlag"] !== null) {
            $this->HitFlag = $param["HitFlag"];
        }

        if (array_key_exists("Score",$param) and $param["Score"] !== null) {
            $this->Score = $param["Score"];
        }

        if (array_key_exists("SubTag",$param) and $param["SubTag"] !== null) {
            $this->SubTag = $param["SubTag"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
