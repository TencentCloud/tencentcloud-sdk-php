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
 * 内置评测集数据
 *
 * @method string getContent() 获取内置数据集原始题目文本
 * @method void setContent(string $Content) 设置内置数据集原始题目文本
 * @method string getGT() 获取标准答案
 * @method void setGT(string $GT) 设置标准答案
 */
class BuiltInEvaluationDatasetItem extends AbstractModel
{
    /**
     * @var string 内置数据集原始题目文本
     */
    public $Content;

    /**
     * @var string 标准答案
     */
    public $GT;

    /**
     * @param string $Content 内置数据集原始题目文本
     * @param string $GT 标准答案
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("GT",$param) and $param["GT"] !== null) {
            $this->GT = $param["GT"];
        }
    }
}
