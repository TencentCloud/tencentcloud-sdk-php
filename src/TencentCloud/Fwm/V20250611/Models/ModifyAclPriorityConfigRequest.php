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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAclPriorityConfig请求参数结构体
 *
 * @method string getMode() 获取优先级生成方式，必填。auto=系统自动分配；manual=手动指定。从 manual 切换为 auto 时，系统会异步将该账号下全部规则组的存量序号重排为 1..N
 * @method void setMode(string $Mode) 设置优先级生成方式，必填。auto=系统自动分配；manual=手动指定。从 manual 切换为 auto 时，系统会异步将该账号下全部规则组的存量序号重排为 1..N
 */
class ModifyAclPriorityConfigRequest extends AbstractModel
{
    /**
     * @var string 优先级生成方式，必填。auto=系统自动分配；manual=手动指定。从 manual 切换为 auto 时，系统会异步将该账号下全部规则组的存量序号重排为 1..N
     */
    public $Mode;

    /**
     * @param string $Mode 优先级生成方式，必填。auto=系统自动分配；manual=手动指定。从 manual 切换为 auto 时，系统会异步将该账号下全部规则组的存量序号重排为 1..N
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }
    }
}
