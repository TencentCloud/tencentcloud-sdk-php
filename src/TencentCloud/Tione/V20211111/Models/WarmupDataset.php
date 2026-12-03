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
 * 模型性能评测预热数据集
 *
 * @method string getSource() 获取预热数据来源，`INPUT` 使用 Dataset 字段，`EVALUATION_SET` 使用 EvaluationSet 字段，`RANDOM` 使用随机数据
 * @method void setSource(string $Source) 设置预热数据来源，`INPUT` 使用 Dataset 字段，`EVALUATION_SET` 使用 EvaluationSet 字段，`RANDOM` 使用随机数据
 * @method SimpleCFSConfig getDataset() 获取预热数据集输入，Source 为 `INPUT` 时填写
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置预热数据集输入，Source 为 `INPUT` 时填写
 * @method EvaluationSet getEvaluationSet() 获取预热使用的评测项，Source 为 `EVALUATION_SET` 时填写
 * @method void setEvaluationSet(EvaluationSet $EvaluationSet) 设置预热使用的评测项，Source 为 `EVALUATION_SET` 时填写
 */
class WarmupDataset extends AbstractModel
{
    /**
     * @var string 预热数据来源，`INPUT` 使用 Dataset 字段，`EVALUATION_SET` 使用 EvaluationSet 字段，`RANDOM` 使用随机数据
     */
    public $Source;

    /**
     * @var SimpleCFSConfig 预热数据集输入，Source 为 `INPUT` 时填写
     */
    public $Dataset;

    /**
     * @var EvaluationSet 预热使用的评测项，Source 为 `EVALUATION_SET` 时填写
     */
    public $EvaluationSet;

    /**
     * @param string $Source 预热数据来源，`INPUT` 使用 Dataset 字段，`EVALUATION_SET` 使用 EvaluationSet 字段，`RANDOM` 使用随机数据
     * @param SimpleCFSConfig $Dataset 预热数据集输入，Source 为 `INPUT` 时填写
     * @param EvaluationSet $EvaluationSet 预热使用的评测项，Source 为 `EVALUATION_SET` 时填写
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
        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }

        if (array_key_exists("EvaluationSet",$param) and $param["EvaluationSet"] !== null) {
            $this->EvaluationSet = new EvaluationSet();
            $this->EvaluationSet->deserialize($param["EvaluationSet"]);
        }
    }
}
