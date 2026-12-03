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
 * 数据集名称-指标配置ID
 *
 * @method string getDatasetName() 获取数据集名称
 * @method void setDatasetName(string $DatasetName) 设置数据集名称
 * @method string getDatasetMetricsId() 获取指标配置ID
 * @method void setDatasetMetricsId(string $DatasetMetricsId) 设置指标配置ID
 */
class DatasetNameWithDatasetMetricsId extends AbstractModel
{
    /**
     * @var string 数据集名称
     */
    public $DatasetName;

    /**
     * @var string 指标配置ID
     */
    public $DatasetMetricsId;

    /**
     * @param string $DatasetName 数据集名称
     * @param string $DatasetMetricsId 指标配置ID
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
        if (array_key_exists("DatasetName",$param) and $param["DatasetName"] !== null) {
            $this->DatasetName = $param["DatasetName"];
        }

        if (array_key_exists("DatasetMetricsId",$param) and $param["DatasetMetricsId"] !== null) {
            $this->DatasetMetricsId = $param["DatasetMetricsId"];
        }
    }
}
