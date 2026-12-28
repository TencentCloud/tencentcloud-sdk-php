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
 * 试题识别结果
 *
 * @method float getAngle() 获取<p>旋转角度</p>
 * @method void setAngle(float $Angle) 设置<p>旋转角度</p>
 * @method integer getHeight() 获取<p>预处理后图片高度</p><p>单位：px</p>
 * @method void setHeight(integer $Height) 设置<p>预处理后图片高度</p><p>单位：px</p>
 * @method integer getWidth() 获取<p>预处理后图片宽度</p><p>单位：px</p>
 * @method void setWidth(integer $Width) 设置<p>预处理后图片宽度</p><p>单位：px</p>
 * @method array getResultList() 获取<p>文档元素</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResultList(array $ResultList) 设置<p>文档元素</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getOrgHeight() 获取<p>输入图片高度</p><p>单位：px</p>
 * @method void setOrgHeight(integer $OrgHeight) 设置<p>输入图片高度</p><p>单位：px</p>
 * @method integer getOrgWidth() 获取<p>输入图片宽度</p><p>单位：px</p>
 * @method void setOrgWidth(integer $OrgWidth) 设置<p>输入图片宽度</p><p>单位：px</p>
 * @method string getImageBase64() 获取<p>废弃字段</p>
 * @method void setImageBase64(string $ImageBase64) 设置<p>废弃字段</p>
 * @method string getReturnImageUrl() 获取<p>预处理后的图片URL,如果开启了图像切边矫正，后续的坐标都是基于当前图片返回的坐标</p>
 * @method void setReturnImageUrl(string $ReturnImageUrl) 设置<p>预处理后的图片URL,如果开启了图像切边矫正，后续的坐标都是基于当前图片返回的坐标</p>
 * @method string getClassName() 获取<p>【批改 API 专属特性】图片类型预判别（常规作业 / 非作业图片 / 无作答痕迹），仅 ModelType = yuanbao_correction_model 且快速模式下生效。其他模型类型不支持该能力。</p>
 * @method void setClassName(string $ClassName) 设置<p>【批改 API 专属特性】图片类型预判别（常规作业 / 非作业图片 / 无作答痕迹），仅 ModelType = yuanbao_correction_model 且快速模式下生效。其他模型类型不支持该能力。</p>
 * @method integer getPageIndex() 获取<p>文档所在页</p>
 * @method void setPageIndex(integer $PageIndex) 设置<p>文档所在页</p>
 * @method string getExamineeInfo() 获取<p>【批改 API 专属特性】单张试卷维度的个人信息，json结构字符串返回<br>当AssistMarkType=3时，会返回 &quot;{"nameIndex": "待批改学生文件序号1"}&quot; 作为多个学生答题卡批改的文件序号标识<br>当AssistMarkType!=3时，会根据开关PaperStudentInfo抽取学生相关信息返回</p>
 * @method void setExamineeInfo(string $ExamineeInfo) 设置<p>【批改 API 专属特性】单张试卷维度的个人信息，json结构字符串返回<br>当AssistMarkType=3时，会返回 &quot;{"nameIndex": "待批改学生文件序号1"}&quot; 作为多个学生答题卡批改的文件序号标识<br>当AssistMarkType!=3时，会根据开关PaperStudentInfo抽取学生相关信息返回</p>
 */
class QuestionInfo extends AbstractModel
{
    /**
     * @var float <p>旋转角度</p>
     */
    public $Angle;

    /**
     * @var integer <p>预处理后图片高度</p><p>单位：px</p>
     */
    public $Height;

    /**
     * @var integer <p>预处理后图片宽度</p><p>单位：px</p>
     */
    public $Width;

    /**
     * @var array <p>文档元素</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResultList;

    /**
     * @var integer <p>输入图片高度</p><p>单位：px</p>
     */
    public $OrgHeight;

    /**
     * @var integer <p>输入图片宽度</p><p>单位：px</p>
     */
    public $OrgWidth;

    /**
     * @var string <p>废弃字段</p>
     */
    public $ImageBase64;

    /**
     * @var string <p>预处理后的图片URL,如果开启了图像切边矫正，后续的坐标都是基于当前图片返回的坐标</p>
     */
    public $ReturnImageUrl;

    /**
     * @var string <p>【批改 API 专属特性】图片类型预判别（常规作业 / 非作业图片 / 无作答痕迹），仅 ModelType = yuanbao_correction_model 且快速模式下生效。其他模型类型不支持该能力。</p>
     */
    public $ClassName;

    /**
     * @var integer <p>文档所在页</p>
     */
    public $PageIndex;

    /**
     * @var string <p>【批改 API 专属特性】单张试卷维度的个人信息，json结构字符串返回<br>当AssistMarkType=3时，会返回 &quot;{"nameIndex": "待批改学生文件序号1"}&quot; 作为多个学生答题卡批改的文件序号标识<br>当AssistMarkType!=3时，会根据开关PaperStudentInfo抽取学生相关信息返回</p>
     */
    public $ExamineeInfo;

    /**
     * @param float $Angle <p>旋转角度</p>
     * @param integer $Height <p>预处理后图片高度</p><p>单位：px</p>
     * @param integer $Width <p>预处理后图片宽度</p><p>单位：px</p>
     * @param array $ResultList <p>文档元素</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $OrgHeight <p>输入图片高度</p><p>单位：px</p>
     * @param integer $OrgWidth <p>输入图片宽度</p><p>单位：px</p>
     * @param string $ImageBase64 <p>废弃字段</p>
     * @param string $ReturnImageUrl <p>预处理后的图片URL,如果开启了图像切边矫正，后续的坐标都是基于当前图片返回的坐标</p>
     * @param string $ClassName <p>【批改 API 专属特性】图片类型预判别（常规作业 / 非作业图片 / 无作答痕迹），仅 ModelType = yuanbao_correction_model 且快速模式下生效。其他模型类型不支持该能力。</p>
     * @param integer $PageIndex <p>文档所在页</p>
     * @param string $ExamineeInfo <p>【批改 API 专属特性】单张试卷维度的个人信息，json结构字符串返回<br>当AssistMarkType=3时，会返回 &quot;{"nameIndex": "待批改学生文件序号1"}&quot; 作为多个学生答题卡批改的文件序号标识<br>当AssistMarkType!=3时，会根据开关PaperStudentInfo抽取学生相关信息返回</p>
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
        if (array_key_exists("Angle",$param) and $param["Angle"] !== null) {
            $this->Angle = $param["Angle"];
        }

        if (array_key_exists("Height",$param) and $param["Height"] !== null) {
            $this->Height = $param["Height"];
        }

        if (array_key_exists("Width",$param) and $param["Width"] !== null) {
            $this->Width = $param["Width"];
        }

        if (array_key_exists("ResultList",$param) and $param["ResultList"] !== null) {
            $this->ResultList = [];
            foreach ($param["ResultList"] as $key => $value){
                $obj = new ResultList();
                $obj->deserialize($value);
                array_push($this->ResultList, $obj);
            }
        }

        if (array_key_exists("OrgHeight",$param) and $param["OrgHeight"] !== null) {
            $this->OrgHeight = $param["OrgHeight"];
        }

        if (array_key_exists("OrgWidth",$param) and $param["OrgWidth"] !== null) {
            $this->OrgWidth = $param["OrgWidth"];
        }

        if (array_key_exists("ImageBase64",$param) and $param["ImageBase64"] !== null) {
            $this->ImageBase64 = $param["ImageBase64"];
        }

        if (array_key_exists("ReturnImageUrl",$param) and $param["ReturnImageUrl"] !== null) {
            $this->ReturnImageUrl = $param["ReturnImageUrl"];
        }

        if (array_key_exists("ClassName",$param) and $param["ClassName"] !== null) {
            $this->ClassName = $param["ClassName"];
        }

        if (array_key_exists("PageIndex",$param) and $param["PageIndex"] !== null) {
            $this->PageIndex = $param["PageIndex"];
        }

        if (array_key_exists("ExamineeInfo",$param) and $param["ExamineeInfo"] !== null) {
            $this->ExamineeInfo = $param["ExamineeInfo"];
        }
    }
}
