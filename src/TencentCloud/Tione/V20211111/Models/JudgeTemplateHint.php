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
 * 打分模板输入提示
 *
 * @method string getHint() 获取提示字段
 * @method void setHint(string $Hint) 设置提示字段
 * @method string getDescription() 获取提示描述
 * @method void setDescription(string $Description) 设置提示描述
 */
class JudgeTemplateHint extends AbstractModel
{
    /**
     * @var string 提示字段
     */
    public $Hint;

    /**
     * @var string 提示描述
     */
    public $Description;

    /**
     * @param string $Hint 提示字段
     * @param string $Description 提示描述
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
        if (array_key_exists("Hint",$param) and $param["Hint"] !== null) {
            $this->Hint = $param["Hint"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
