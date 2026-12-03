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
 * 基线对比概览中的基线摘要
 *
 * @method string getBaselineId() 获取基线ID
 * @method void setBaselineId(string $BaselineId) 设置基线ID
 * @method string getName() 获取基线名称
 * @method void setName(string $Name) 设置基线名称
 * @method string getCategory() 获取基线类别，只会是 QUALITY 或 EFFICIENCY；CAPABILITY 基线不参与对比
 * @method void setCategory(string $Category) 设置基线类别，只会是 QUALITY 或 EFFICIENCY；CAPABILITY 基线不参与对比
 * @method string getUpdateTime() 获取基线更新时间
 * @method void setUpdateTime(string $UpdateTime) 设置基线更新时间
 */
class BaselineComparisonBrief extends AbstractModel
{
    /**
     * @var string 基线ID
     */
    public $BaselineId;

    /**
     * @var string 基线名称
     */
    public $Name;

    /**
     * @var string 基线类别，只会是 QUALITY 或 EFFICIENCY；CAPABILITY 基线不参与对比
     */
    public $Category;

    /**
     * @var string 基线更新时间
     */
    public $UpdateTime;

    /**
     * @param string $BaselineId 基线ID
     * @param string $Name 基线名称
     * @param string $Category 基线类别，只会是 QUALITY 或 EFFICIENCY；CAPABILITY 基线不参与对比
     * @param string $UpdateTime 基线更新时间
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
        if (array_key_exists("BaselineId",$param) and $param["BaselineId"] !== null) {
            $this->BaselineId = $param["BaselineId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
