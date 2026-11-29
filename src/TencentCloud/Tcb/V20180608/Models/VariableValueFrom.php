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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 环境变量引用来源配置，支持通过 FieldRef 引用环境级 Secret。
 *
 * @method VariableFieldRef getFieldRef() 获取<p>引用的字段路径配置对象，用于指定引用的环境级 Secret 路径与是否可选。</p>
 * @method void setFieldRef(VariableFieldRef $FieldRef) 设置<p>引用的字段路径配置对象，用于指定引用的环境级 Secret 路径与是否可选。</p>
 */
class VariableValueFrom extends AbstractModel
{
    /**
     * @var VariableFieldRef <p>引用的字段路径配置对象，用于指定引用的环境级 Secret 路径与是否可选。</p>
     */
    public $FieldRef;

    /**
     * @param VariableFieldRef $FieldRef <p>引用的字段路径配置对象，用于指定引用的环境级 Secret 路径与是否可选。</p>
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
        if (array_key_exists("FieldRef",$param) and $param["FieldRef"] !== null) {
            $this->FieldRef = new VariableFieldRef();
            $this->FieldRef->deserialize($param["FieldRef"]);
        }
    }
}
