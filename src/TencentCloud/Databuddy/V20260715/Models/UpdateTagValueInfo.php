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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 修改标签值入参
 *
 * @method integer getTagValueId() 获取标签值ID（必填）；0 表示新增；来源：ListTags 返回的 Items[].TagValues[].TagValueId
 * @method void setTagValueId(integer $TagValueId) 设置标签值ID（必填）；0 表示新增；来源：ListTags 返回的 Items[].TagValues[].TagValueId
 * @method string getTagValue() 获取标签值内容（可选，不传则保持原值）
 * @method void setTagValue(string $TagValue) 设置标签值内容（可选，不传则保持原值）
 * @method integer getWeight() 获取标签值权重（可选，不传则保持原值）
 * @method void setWeight(integer $Weight) 设置标签值权重（可选，不传则保持原值）
 * @method boolean getDeleteFlag() 获取删除标志：true-删除该标签值，false-保留
 * @method void setDeleteFlag(boolean $DeleteFlag) 设置删除标志：true-删除该标签值，false-保留
 */
class UpdateTagValueInfo extends AbstractModel
{
    /**
     * @var integer 标签值ID（必填）；0 表示新增；来源：ListTags 返回的 Items[].TagValues[].TagValueId
     */
    public $TagValueId;

    /**
     * @var string 标签值内容（可选，不传则保持原值）
     */
    public $TagValue;

    /**
     * @var integer 标签值权重（可选，不传则保持原值）
     */
    public $Weight;

    /**
     * @var boolean 删除标志：true-删除该标签值，false-保留
     */
    public $DeleteFlag;

    /**
     * @param integer $TagValueId 标签值ID（必填）；0 表示新增；来源：ListTags 返回的 Items[].TagValues[].TagValueId
     * @param string $TagValue 标签值内容（可选，不传则保持原值）
     * @param integer $Weight 标签值权重（可选，不传则保持原值）
     * @param boolean $DeleteFlag 删除标志：true-删除该标签值，false-保留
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
        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Weight",$param) and $param["Weight"] !== null) {
            $this->Weight = $param["Weight"];
        }

        if (array_key_exists("DeleteFlag",$param) and $param["DeleteFlag"] !== null) {
            $this->DeleteFlag = $param["DeleteFlag"];
        }
    }
}
