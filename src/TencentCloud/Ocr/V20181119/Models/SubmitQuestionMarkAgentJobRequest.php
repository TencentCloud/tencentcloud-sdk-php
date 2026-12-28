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
 * SubmitQuestionMarkAgentJob请求参数结构体
 *
 * @method string getImageBase64() 获取<p>图片/PDF的 Base64 值。要求Base64不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片的 ImageUrl、ImageBase64 必须提供一个，如果都提供，只使用 ImageUrl。</p>
 * @method void setImageBase64(string $ImageBase64) 设置<p>图片/PDF的 Base64 值。要求Base64不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片的 ImageUrl、ImageBase64 必须提供一个，如果都提供，只使用 ImageUrl。</p>
 * @method string getImageUrl() 获取<p>图片/PDF的 Url 地址。要求图片经Base64编码后不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片下载时间不超过 3 秒。图片存储于腾讯云的 Url 可保障更高的下载速度和稳定性，建议图片存储于腾讯云。非腾讯云存储的 Url 速度和稳定性可能受一定影响。</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>图片/PDF的 Url 地址。要求图片经Base64编码后不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片下载时间不超过 3 秒。图片存储于腾讯云的 Url 可保障更高的下载速度和稳定性，建议图片存储于腾讯云。非腾讯云存储的 Url 速度和稳定性可能受一定影响。</p>
 * @method integer getPdfPageNumber() 获取<p>不传则默认识别整个PDF，如果识别单页则输入指定页码</p>
 * @method void setPdfPageNumber(integer $PdfPageNumber) 设置<p>不传则默认识别整个PDF，如果识别单页则输入指定页码</p>
 * @method boolean getBoolSingleQuestion() 获取<p>表示整张试卷批改需要先切题，默认为false</p>
 * @method void setBoolSingleQuestion(boolean $BoolSingleQuestion) 设置<p>表示整张试卷批改需要先切题，默认为false</p>
 * @method boolean getEnableDeepThink() 获取<p>默认false 表示关闭深度思考  true 表示打开深度思考，更深层次推理分析，速度更慢</p>
 * @method void setEnableDeepThink(boolean $EnableDeepThink) 设置<p>默认false 表示关闭深度思考  true 表示打开深度思考，更深层次推理分析，速度更慢</p>
 * @method string getQuestionConfigMap() 获取<p>题目信息输出配置（默认快速模式只输出题目外层题目边框坐标、批改答案、手写答案坐标、答案分析、正确答案）</p><p>当key为QuickGradingEnabled value为false表示关闭快速模式（速度会变慢），新增输出手写作答、题干、插图坐标、知识点；<br>当key为StepCorrection value为true表示启用步骤级批改（速度会变慢）；<br>当key为PaperStudentInfo value为true表示需要返回单张试卷维度的个人信息（比如姓名、学号、班级信息）；</p><p><em>备注：可通过ModelType切换模型体验不同模型的<strong>快速模式</strong>，速度都是8s左右，效果各有优劣</em></p>
 * @method void setQuestionConfigMap(string $QuestionConfigMap) 设置<p>题目信息输出配置（默认快速模式只输出题目外层题目边框坐标、批改答案、手写答案坐标、答案分析、正确答案）</p><p>当key为QuickGradingEnabled value为false表示关闭快速模式（速度会变慢），新增输出手写作答、题干、插图坐标、知识点；<br>当key为StepCorrection value为true表示启用步骤级批改（速度会变慢）；<br>当key为PaperStudentInfo value为true表示需要返回单张试卷维度的个人信息（比如姓名、学号、班级信息）；</p><p><em>备注：可通过ModelType切换模型体验不同模型的<strong>快速模式</strong>，速度都是8s左右，效果各有优劣</em></p>
 * @method string getReferenceAnswer() 获取<p>【废弃字段】</p>
 * @method void setReferenceAnswer(string $ReferenceAnswer) 设置<p>【废弃字段】</p>
 * @method array getImageBase64List() 获取<p>批量base64图片入口，每个base64参考单独ImageBase64参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为0时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
 * @method void setImageBase64List(array $ImageBase64List) 设置<p>批量base64图片入口，每个base64参考单独ImageBase64参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为0时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
 * @method array getImageUrlList() 获取<p>批量ImageUrl图片入口，每个ImageUrl参考单独ImageUrl参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N 来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为1时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
 * @method void setImageUrlList(array $ImageUrlList) 设置<p>批量ImageUrl图片入口，每个ImageUrl参考单独ImageUrl参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N 来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为1时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
 * @method integer getAssistMarkType() 获取<p>辅助批改类型，默认0</p><p>枚举值：</p><ul><li>0： 无辅助批改，直接模型批改</li><li>1： 单题文本辅助批改，配合AnswerAssistMap使用</li><li>2： 整页辅助批改，待批改试卷使用ImageUrl/ImageBase64，答案部分使用ImageBase64List.N/ImageUrlList.N</li><li>3： 答题卡批改模式。支持「答题卡 + 参考试卷（含答案/不含答案）」与「待批改试卷 + 标准答案试卷」多种组合。其中 ImageUrl / ImageBase64 传入参考试卷（支持多页），ImageBase64List.N / ImageUrlList.N 传入答题卡（最多 50 份，每份支持多页）。<strong>该模式当前仅支持按题计费，后续将支持按页计费（按答题卡与参考试卷总页数结算）</strong>。</li></ul>
 * @method void setAssistMarkType(integer $AssistMarkType) 设置<p>辅助批改类型，默认0</p><p>枚举值：</p><ul><li>0： 无辅助批改，直接模型批改</li><li>1： 单题文本辅助批改，配合AnswerAssistMap使用</li><li>2： 整页辅助批改，待批改试卷使用ImageUrl/ImageBase64，答案部分使用ImageBase64List.N/ImageUrlList.N</li><li>3： 答题卡批改模式。支持「答题卡 + 参考试卷（含答案/不含答案）」与「待批改试卷 + 标准答案试卷」多种组合。其中 ImageUrl / ImageBase64 传入参考试卷（支持多页），ImageBase64List.N / ImageUrlList.N 传入答题卡（最多 50 份，每份支持多页）。<strong>该模式当前仅支持按题计费，后续将支持按页计费（按答题卡与参考试卷总页数结算）</strong>。</li></ul>
 * @method string getAnswerAssistMap() 获取<p>单题辅助批改文本内容列表，当AssistMarkType为1时生效，用于提供题目相关的辅助文本信息。</p><ol><li>当key为ReferenceAnswer，value可以输入单题的辅助答案文本。</li><li>当key为QuestionAuxStem，value可以输入单题的辅助题干。</li></ol>
 * @method void setAnswerAssistMap(string $AnswerAssistMap) 设置<p>单题辅助批改文本内容列表，当AssistMarkType为1时生效，用于提供题目相关的辅助文本信息。</p><ol><li>当key为ReferenceAnswer，value可以输入单题的辅助答案文本。</li><li>当key为QuestionAuxStem，value可以输入单题的辅助题干。</li></ol>
 * @method boolean getEnableImageCrop() 获取<p>是否开启切边、弯曲矫正、方向矫正，开启则批改之前先做图片前处理，图片url地址返回在查询接口的QuestionInfo-&gt; ReturnImageUrl中,默认为false不开启</p>
 * @method void setEnableImageCrop(boolean $EnableImageCrop) 设置<p>是否开启切边、弯曲矫正、方向矫正，开启则批改之前先做图片前处理，图片url地址返回在查询接口的QuestionInfo-&gt; ReturnImageUrl中,默认为false不开启</p>
 * @method string getModelType() 获取<p>批改模型选择，默认：yuanbao_correction_model</p><p>枚举值：</p><ul><li>yuanbao_correction_model： 快速批改模型平均耗时8s。针对单题跨栏、多栏（≥2栏）排版及子题数超过 30 道的复杂算式场景，耗时约为快速批改模式的 2 倍+。</li><li>youtu_correction_model： 深度批改模型平均耗时12-30s。全场景支持，<strong>精度更高，并且支持题目级置信度返回</strong>。</li></ul>
 * @method void setModelType(string $ModelType) 设置<p>批改模型选择，默认：yuanbao_correction_model</p><p>枚举值：</p><ul><li>yuanbao_correction_model： 快速批改模型平均耗时8s。针对单题跨栏、多栏（≥2栏）排版及子题数超过 30 道的复杂算式场景，耗时约为快速批改模式的 2 倍+。</li><li>youtu_correction_model： 深度批改模型平均耗时12-30s。全场景支持，<strong>精度更高，并且支持题目级置信度返回</strong>。</li></ul>
 */
class SubmitQuestionMarkAgentJobRequest extends AbstractModel
{
    /**
     * @var string <p>图片/PDF的 Base64 值。要求Base64不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片的 ImageUrl、ImageBase64 必须提供一个，如果都提供，只使用 ImageUrl。</p>
     */
    public $ImageBase64;

    /**
     * @var string <p>图片/PDF的 Url 地址。要求图片经Base64编码后不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片下载时间不超过 3 秒。图片存储于腾讯云的 Url 可保障更高的下载速度和稳定性，建议图片存储于腾讯云。非腾讯云存储的 Url 速度和稳定性可能受一定影响。</p>
     */
    public $ImageUrl;

    /**
     * @var integer <p>不传则默认识别整个PDF，如果识别单页则输入指定页码</p>
     */
    public $PdfPageNumber;

    /**
     * @var boolean <p>表示整张试卷批改需要先切题，默认为false</p>
     * @deprecated
     */
    public $BoolSingleQuestion;

    /**
     * @var boolean <p>默认false 表示关闭深度思考  true 表示打开深度思考，更深层次推理分析，速度更慢</p>
     * @deprecated
     */
    public $EnableDeepThink;

    /**
     * @var string <p>题目信息输出配置（默认快速模式只输出题目外层题目边框坐标、批改答案、手写答案坐标、答案分析、正确答案）</p><p>当key为QuickGradingEnabled value为false表示关闭快速模式（速度会变慢），新增输出手写作答、题干、插图坐标、知识点；<br>当key为StepCorrection value为true表示启用步骤级批改（速度会变慢）；<br>当key为PaperStudentInfo value为true表示需要返回单张试卷维度的个人信息（比如姓名、学号、班级信息）；</p><p><em>备注：可通过ModelType切换模型体验不同模型的<strong>快速模式</strong>，速度都是8s左右，效果各有优劣</em></p>
     */
    public $QuestionConfigMap;

    /**
     * @var string <p>【废弃字段】</p>
     * @deprecated
     */
    public $ReferenceAnswer;

    /**
     * @var array <p>批量base64图片入口，每个base64参考单独ImageBase64参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为0时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
     */
    public $ImageBase64List;

    /**
     * @var array <p>批量ImageUrl图片入口，每个ImageUrl参考单独ImageUrl参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N 来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为1时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
     */
    public $ImageUrlList;

    /**
     * @var integer <p>辅助批改类型，默认0</p><p>枚举值：</p><ul><li>0： 无辅助批改，直接模型批改</li><li>1： 单题文本辅助批改，配合AnswerAssistMap使用</li><li>2： 整页辅助批改，待批改试卷使用ImageUrl/ImageBase64，答案部分使用ImageBase64List.N/ImageUrlList.N</li><li>3： 答题卡批改模式。支持「答题卡 + 参考试卷（含答案/不含答案）」与「待批改试卷 + 标准答案试卷」多种组合。其中 ImageUrl / ImageBase64 传入参考试卷（支持多页），ImageBase64List.N / ImageUrlList.N 传入答题卡（最多 50 份，每份支持多页）。<strong>该模式当前仅支持按题计费，后续将支持按页计费（按答题卡与参考试卷总页数结算）</strong>。</li></ul>
     */
    public $AssistMarkType;

    /**
     * @var string <p>单题辅助批改文本内容列表，当AssistMarkType为1时生效，用于提供题目相关的辅助文本信息。</p><ol><li>当key为ReferenceAnswer，value可以输入单题的辅助答案文本。</li><li>当key为QuestionAuxStem，value可以输入单题的辅助题干。</li></ol>
     */
    public $AnswerAssistMap;

    /**
     * @var boolean <p>是否开启切边、弯曲矫正、方向矫正，开启则批改之前先做图片前处理，图片url地址返回在查询接口的QuestionInfo-&gt; ReturnImageUrl中,默认为false不开启</p>
     */
    public $EnableImageCrop;

    /**
     * @var string <p>批改模型选择，默认：yuanbao_correction_model</p><p>枚举值：</p><ul><li>yuanbao_correction_model： 快速批改模型平均耗时8s。针对单题跨栏、多栏（≥2栏）排版及子题数超过 30 道的复杂算式场景，耗时约为快速批改模式的 2 倍+。</li><li>youtu_correction_model： 深度批改模型平均耗时12-30s。全场景支持，<strong>精度更高，并且支持题目级置信度返回</strong>。</li></ul>
     */
    public $ModelType;

    /**
     * @param string $ImageBase64 <p>图片/PDF的 Base64 值。要求Base64不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片的 ImageUrl、ImageBase64 必须提供一个，如果都提供，只使用 ImageUrl。</p>
     * @param string $ImageUrl <p>图片/PDF的 Url 地址。要求图片经Base64编码后不超过10M，分辨率建议600*800以上，支持PNG、JPG、JPEG、BMP、PDF格式。图片下载时间不超过 3 秒。图片存储于腾讯云的 Url 可保障更高的下载速度和稳定性，建议图片存储于腾讯云。非腾讯云存储的 Url 速度和稳定性可能受一定影响。</p>
     * @param integer $PdfPageNumber <p>不传则默认识别整个PDF，如果识别单页则输入指定页码</p>
     * @param boolean $BoolSingleQuestion <p>表示整张试卷批改需要先切题，默认为false</p>
     * @param boolean $EnableDeepThink <p>默认false 表示关闭深度思考  true 表示打开深度思考，更深层次推理分析，速度更慢</p>
     * @param string $QuestionConfigMap <p>题目信息输出配置（默认快速模式只输出题目外层题目边框坐标、批改答案、手写答案坐标、答案分析、正确答案）</p><p>当key为QuickGradingEnabled value为false表示关闭快速模式（速度会变慢），新增输出手写作答、题干、插图坐标、知识点；<br>当key为StepCorrection value为true表示启用步骤级批改（速度会变慢）；<br>当key为PaperStudentInfo value为true表示需要返回单张试卷维度的个人信息（比如姓名、学号、班级信息）；</p><p><em>备注：可通过ModelType切换模型体验不同模型的<strong>快速模式</strong>，速度都是8s左右，效果各有优劣</em></p>
     * @param string $ReferenceAnswer <p>【废弃字段】</p>
     * @param array $ImageBase64List <p>批量base64图片入口，每个base64参考单独ImageBase64参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为0时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
     * @param array $ImageUrlList <p>批量ImageUrl图片入口，每个ImageUrl参考单独ImageUrl参数规则。</p><ol><li>当AssistMarkType为2时，用于提供题目相关的辅助批改图片信息.ImageBase64List.N/ImageUrlList.N 来输入含正确解析试卷，最多1张</li><li>当AssistMarkType为1时，ImageBase64List.N/ImageUrlList.N图片会执行多图同时批改逻辑（解决单题跨页场景）</li></ol>
     * @param integer $AssistMarkType <p>辅助批改类型，默认0</p><p>枚举值：</p><ul><li>0： 无辅助批改，直接模型批改</li><li>1： 单题文本辅助批改，配合AnswerAssistMap使用</li><li>2： 整页辅助批改，待批改试卷使用ImageUrl/ImageBase64，答案部分使用ImageBase64List.N/ImageUrlList.N</li><li>3： 答题卡批改模式。支持「答题卡 + 参考试卷（含答案/不含答案）」与「待批改试卷 + 标准答案试卷」多种组合。其中 ImageUrl / ImageBase64 传入参考试卷（支持多页），ImageBase64List.N / ImageUrlList.N 传入答题卡（最多 50 份，每份支持多页）。<strong>该模式当前仅支持按题计费，后续将支持按页计费（按答题卡与参考试卷总页数结算）</strong>。</li></ul>
     * @param string $AnswerAssistMap <p>单题辅助批改文本内容列表，当AssistMarkType为1时生效，用于提供题目相关的辅助文本信息。</p><ol><li>当key为ReferenceAnswer，value可以输入单题的辅助答案文本。</li><li>当key为QuestionAuxStem，value可以输入单题的辅助题干。</li></ol>
     * @param boolean $EnableImageCrop <p>是否开启切边、弯曲矫正、方向矫正，开启则批改之前先做图片前处理，图片url地址返回在查询接口的QuestionInfo-&gt; ReturnImageUrl中,默认为false不开启</p>
     * @param string $ModelType <p>批改模型选择，默认：yuanbao_correction_model</p><p>枚举值：</p><ul><li>yuanbao_correction_model： 快速批改模型平均耗时8s。针对单题跨栏、多栏（≥2栏）排版及子题数超过 30 道的复杂算式场景，耗时约为快速批改模式的 2 倍+。</li><li>youtu_correction_model： 深度批改模型平均耗时12-30s。全场景支持，<strong>精度更高，并且支持题目级置信度返回</strong>。</li></ul>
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
        if (array_key_exists("ImageBase64",$param) and $param["ImageBase64"] !== null) {
            $this->ImageBase64 = $param["ImageBase64"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("PdfPageNumber",$param) and $param["PdfPageNumber"] !== null) {
            $this->PdfPageNumber = $param["PdfPageNumber"];
        }

        if (array_key_exists("BoolSingleQuestion",$param) and $param["BoolSingleQuestion"] !== null) {
            $this->BoolSingleQuestion = $param["BoolSingleQuestion"];
        }

        if (array_key_exists("EnableDeepThink",$param) and $param["EnableDeepThink"] !== null) {
            $this->EnableDeepThink = $param["EnableDeepThink"];
        }

        if (array_key_exists("QuestionConfigMap",$param) and $param["QuestionConfigMap"] !== null) {
            $this->QuestionConfigMap = $param["QuestionConfigMap"];
        }

        if (array_key_exists("ReferenceAnswer",$param) and $param["ReferenceAnswer"] !== null) {
            $this->ReferenceAnswer = $param["ReferenceAnswer"];
        }

        if (array_key_exists("ImageBase64List",$param) and $param["ImageBase64List"] !== null) {
            $this->ImageBase64List = $param["ImageBase64List"];
        }

        if (array_key_exists("ImageUrlList",$param) and $param["ImageUrlList"] !== null) {
            $this->ImageUrlList = $param["ImageUrlList"];
        }

        if (array_key_exists("AssistMarkType",$param) and $param["AssistMarkType"] !== null) {
            $this->AssistMarkType = $param["AssistMarkType"];
        }

        if (array_key_exists("AnswerAssistMap",$param) and $param["AnswerAssistMap"] !== null) {
            $this->AnswerAssistMap = $param["AnswerAssistMap"];
        }

        if (array_key_exists("EnableImageCrop",$param) and $param["EnableImageCrop"] !== null) {
            $this->EnableImageCrop = $param["EnableImageCrop"];
        }

        if (array_key_exists("ModelType",$param) and $param["ModelType"] !== null) {
            $this->ModelType = $param["ModelType"];
        }
    }
}
