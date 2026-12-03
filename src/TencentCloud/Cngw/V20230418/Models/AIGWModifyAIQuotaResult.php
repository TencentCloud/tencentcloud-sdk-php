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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 修改配额接口响应结构
 *
 * @method boolean getSuccess() 获取<p>修改是否成功</p><p>枚举值：</p><ul><li>true： 修改成功</li><li>false： 修改失败</li></ul>
 * @method void setSuccess(boolean $Success) 设置<p>修改是否成功</p><p>枚举值：</p><ul><li>true： 修改成功</li><li>false： 修改失败</li></ul>
 * @method boolean getSourceChanged() 获取<p>Source字段是否发生修改</p><p>枚举值：</p><ul><li>true： Source字段发生修改</li><li>false： Source字段未发生修改</li></ul><p>ConsumerGroup 规则始终返回 false。</p>
 * @method void setSourceChanged(boolean $SourceChanged) 设置<p>Source字段是否发生修改</p><p>枚举值：</p><ul><li>true： Source字段发生修改</li><li>false： Source字段未发生修改</li></ul><p>ConsumerGroup 规则始终返回 false。</p>
 */
class AIGWModifyAIQuotaResult extends AbstractModel
{
    /**
     * @var boolean <p>修改是否成功</p><p>枚举值：</p><ul><li>true： 修改成功</li><li>false： 修改失败</li></ul>
     */
    public $Success;

    /**
     * @var boolean <p>Source字段是否发生修改</p><p>枚举值：</p><ul><li>true： Source字段发生修改</li><li>false： Source字段未发生修改</li></ul><p>ConsumerGroup 规则始终返回 false。</p>
     */
    public $SourceChanged;

    /**
     * @param boolean $Success <p>修改是否成功</p><p>枚举值：</p><ul><li>true： 修改成功</li><li>false： 修改失败</li></ul>
     * @param boolean $SourceChanged <p>Source字段是否发生修改</p><p>枚举值：</p><ul><li>true： Source字段发生修改</li><li>false： Source字段未发生修改</li></ul><p>ConsumerGroup 规则始终返回 false。</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("SourceChanged",$param) and $param["SourceChanged"] !== null) {
            $this->SourceChanged = $param["SourceChanged"];
        }
    }
}
