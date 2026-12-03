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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 裁判模型打分阶段。之所以使用 Type 区别类型，而不是使用不同的数据结构，是为了便于算法人员批量配置。
 *
 * @method string getType() 获取PREPROCESS 前处理     JUDGE_MODEL 裁判员模型
POSTPROCESS 后处理
 * @method void setType(string $Type) 设置PREPROCESS 前处理     JUDGE_MODEL 裁判员模型
POSTPROCESS 后处理
 * @method string getFileContent() 获取（前处理/后处理的）脚本内容
 * @method void setFileContent(string $FileContent) 设置（前处理/后处理的）脚本内容
 * @method JudgeModel getJudgeModel() 获取裁判模型配置
 * @method void setJudgeModel(JudgeModel $JudgeModel) 设置裁判模型配置
 * @method string getTemplateId() 获取处理脚本模板ID
 * @method void setTemplateId(string $TemplateId) 设置处理脚本模板ID
 */
class PipelineItem extends AbstractModel
{
    /**
     * @var string PREPROCESS 前处理     JUDGE_MODEL 裁判员模型
POSTPROCESS 后处理
     */
    public $Type;

    /**
     * @var string （前处理/后处理的）脚本内容
     */
    public $FileContent;

    /**
     * @var JudgeModel 裁判模型配置
     */
    public $JudgeModel;

    /**
     * @var string 处理脚本模板ID
     */
    public $TemplateId;

    /**
     * @param string $Type PREPROCESS 前处理     JUDGE_MODEL 裁判员模型
POSTPROCESS 后处理
     * @param string $FileContent （前处理/后处理的）脚本内容
     * @param JudgeModel $JudgeModel 裁判模型配置
     * @param string $TemplateId 处理脚本模板ID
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("FileContent",$param) and $param["FileContent"] !== null) {
            $this->FileContent = $param["FileContent"];
        }

        if (array_key_exists("JudgeModel",$param) and $param["JudgeModel"] !== null) {
            $this->JudgeModel = new JudgeModel();
            $this->JudgeModel->deserialize($param["JudgeModel"]);
        }

        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }
    }
}
