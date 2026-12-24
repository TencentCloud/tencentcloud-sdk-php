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
 * ModifyOrganizationAutoShareConfig请求参数结构体
 *
 * @method boolean getEnabled() 获取<p>自动共享开关。true 表示开启或修改自动共享配置，false 表示关闭自动共享。<br>补充说明：关闭时仅可传入 Enabled=false，传入其他字段返回参数错误；关闭仅停止后续自动共享，不撤销已产生的共享。</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>自动共享开关。true 表示开启或修改自动共享配置，false 表示关闭自动共享。<br>补充说明：关闭时仅可传入 Enabled=false，传入其他字段返回参数错误；关闭仅停止后续自动共享，不撤销已产生的共享。</p>
 * @method integer getOwnerAppID() 获取<p>作为共享来源的订单账号 AppID。<br>补充说明：Enabled 为 true 时必填，且需为当前集团的管理员或委派管理员账号、可管理全部集团成员（仅管理部分成员的委派管理员不可选），可通过 DescribeOrganizationAutoShareConfig 接口获取。</p>
 * @method void setOwnerAppID(integer $OwnerAppID) 设置<p>作为共享来源的订单账号 AppID。<br>补充说明：Enabled 为 true 时必填，且需为当前集团的管理员或委派管理员账号、可管理全部集团成员（仅管理部分成员的委派管理员不可选），可通过 DescribeOrganizationAutoShareConfig 接口获取。</p>
 * @method string getAccountScope() 获取<p>自动共享的账号范围。取值：<br>ALL：全部集团账号<br>ADMIN：管理员和委派管理员<br>补充说明：Enabled 为 true 时必填。</p>
 * @method void setAccountScope(string $AccountScope) 设置<p>自动共享的账号范围。取值：<br>ALL：全部集团账号<br>ADMIN：管理员和委派管理员<br>补充说明：Enabled 为 true 时必填。</p>
 * @method array getModuleList() 获取<p>开启自动共享的计费模块列表<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描<br>RASP: 应用防护<br>补充说明：Enabled 为 true 时必填，至少传入一项，最多 9 项，不支持重复；同一订单表的模块不可同时传入。COS 审计不支持集团自动共享，请通过 ModifyCosAuditMonitorAccount 接口维护共享。</p>
 * @method void setModuleList(array $ModuleList) 设置<p>开启自动共享的计费模块列表<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描<br>RASP: 应用防护<br>补充说明：Enabled 为 true 时必填，至少传入一项，最多 9 项，不支持重复；同一订单表的模块不可同时传入。COS 审计不支持集团自动共享，请通过 ModifyCosAuditMonitorAccount 接口维护共享。</p>
 */
class ModifyOrganizationAutoShareConfigRequest extends AbstractModel
{
    /**
     * @var boolean <p>自动共享开关。true 表示开启或修改自动共享配置，false 表示关闭自动共享。<br>补充说明：关闭时仅可传入 Enabled=false，传入其他字段返回参数错误；关闭仅停止后续自动共享，不撤销已产生的共享。</p>
     */
    public $Enabled;

    /**
     * @var integer <p>作为共享来源的订单账号 AppID。<br>补充说明：Enabled 为 true 时必填，且需为当前集团的管理员或委派管理员账号、可管理全部集团成员（仅管理部分成员的委派管理员不可选），可通过 DescribeOrganizationAutoShareConfig 接口获取。</p>
     */
    public $OwnerAppID;

    /**
     * @var string <p>自动共享的账号范围。取值：<br>ALL：全部集团账号<br>ADMIN：管理员和委派管理员<br>补充说明：Enabled 为 true 时必填。</p>
     */
    public $AccountScope;

    /**
     * @var array <p>开启自动共享的计费模块列表<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描<br>RASP: 应用防护<br>补充说明：Enabled 为 true 时必填，至少传入一项，最多 9 项，不支持重复；同一订单表的模块不可同时传入。COS 审计不支持集团自动共享，请通过 ModifyCosAuditMonitorAccount 接口维护共享。</p>
     */
    public $ModuleList;

    /**
     * @param boolean $Enabled <p>自动共享开关。true 表示开启或修改自动共享配置，false 表示关闭自动共享。<br>补充说明：关闭时仅可传入 Enabled=false，传入其他字段返回参数错误；关闭仅停止后续自动共享，不撤销已产生的共享。</p>
     * @param integer $OwnerAppID <p>作为共享来源的订单账号 AppID。<br>补充说明：Enabled 为 true 时必填，且需为当前集团的管理员或委派管理员账号、可管理全部集团成员（仅管理部分成员的委派管理员不可选），可通过 DescribeOrganizationAutoShareConfig 接口获取。</p>
     * @param string $AccountScope <p>自动共享的账号范围。取值：<br>ALL：全部集团账号<br>ADMIN：管理员和委派管理员<br>补充说明：Enabled 为 true 时必填。</p>
     * @param array $ModuleList <p>开启自动共享的计费模块列表<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描<br>RASP: 应用防护<br>补充说明：Enabled 为 true 时必填，至少传入一项，最多 9 项，不支持重复；同一订单表的模块不可同时传入。COS 审计不支持集团自动共享，请通过 ModifyCosAuditMonitorAccount 接口维护共享。</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("OwnerAppID",$param) and $param["OwnerAppID"] !== null) {
            $this->OwnerAppID = $param["OwnerAppID"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = $param["ModuleList"];
        }
    }
}
