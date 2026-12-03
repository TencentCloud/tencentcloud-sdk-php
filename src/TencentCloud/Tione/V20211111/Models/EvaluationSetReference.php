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
 * 评测项变更的部分
 *
 * @method string getEvaluationSetId() 获取评测项ID
 * @method void setEvaluationSetId(string $EvaluationSetId) 设置评测项ID
 * @method SimpleCFSConfig getDataset() 获取针对评测项进行了修改的部分
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置针对评测项进行了修改的部分
 * @method string getSource() 获取评测项来源
 * @method void setSource(string $Source) 设置评测项来源
 */
class EvaluationSetReference extends AbstractModel
{
    /**
     * @var string 评测项ID
     */
    public $EvaluationSetId;

    /**
     * @var SimpleCFSConfig 针对评测项进行了修改的部分
     */
    public $Dataset;

    /**
     * @var string 评测项来源
     */
    public $Source;

    /**
     * @param string $EvaluationSetId 评测项ID
     * @param SimpleCFSConfig $Dataset 针对评测项进行了修改的部分
     * @param string $Source 评测项来源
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
        if (array_key_exists("EvaluationSetId",$param) and $param["EvaluationSetId"] !== null) {
            $this->EvaluationSetId = $param["EvaluationSetId"];
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }
    }
}
