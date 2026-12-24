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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 自动共享模块信息
 *
 * @method string getModule() 获取计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
 * @method void setModule(string $Module) 设置计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
 * @method boolean getEnabled() 获取该模块是否已在保存的配置中开启。true 表示已开启自动共享，false 表示未开启。
 * @method void setEnabled(boolean $Enabled) 设置该模块是否已在保存的配置中开启。true 表示已开启自动共享，false 表示未开启。
 */
class AutoShareModule extends AbstractModel
{
    /**
     * @var string 计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
     */
    public $Module;

    /**
     * @var boolean 该模块是否已在保存的配置中开启。true 表示已开启自动共享，false 表示未开启。
     */
    public $Enabled;

    /**
     * @param string $Module 计费模块
枚举值：
AKSK：云API异常监测
DNS：DNS威胁监测
SDL：日志分析
DSPM：数据安全态势管理
CSPM：云安全态势管理
CWP：主机安全
IMAGE_SCAN：容器镜像扫描
CONTAINER：容器安全
NET_SCAN：网络漏洞扫描
     * @param boolean $Enabled 该模块是否已在保存的配置中开启。true 表示已开启自动共享，false 表示未开启。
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
        if (array_key_exists("Module",$param) and $param["Module"] !== null) {
            $this->Module = $param["Module"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }
    }
}
