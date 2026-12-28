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
 * 计费模块的共享配额信息
 *
 * @method string getModule() 获取<p>计费模块<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描</p>
 * @method void setModule(string $Module) 设置<p>计费模块<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描</p>
 * @method boolean getHasOrder() 获取<p>该模块是否有有效订单。true 表示有有效订单、可共享，false 表示无有效订单、不可共享。</p>
 * @method void setHasOrder(boolean $HasOrder) 设置<p>该模块是否有有效订单。true 表示有有效订单、可共享，false 表示无有效订单、不可共享。</p>
 * @method array getSharedAppIDList() 获取<p>该模块当前已共享的账号 AppID 列表。最多为组织成员数，不支持重复；无有效订单时返回空数组。</p>
 * @method void setSharedAppIDList(array $SharedAppIDList) 设置<p>该模块当前已共享的账号 AppID 列表。最多为组织成员数，不支持重复；无有效订单时返回空数组。</p>
 * @method array getShareableAppIDList() 获取<p>该模块可共享给目标账号集合的 AppID 列表。最多为组织成员数，已排除操作者自身、已自行购买该模块配额的账号、已被其他账号共享该模块配额的账号；操作者无有效订单时返回空数组。</p>
 * @method void setShareableAppIDList(array $ShareableAppIDList) 设置<p>该模块可共享给目标账号集合的 AppID 列表。最多为组织成员数，已排除操作者自身、已自行购买该模块配额的账号、已被其他账号共享该模块配额的账号；操作者无有效订单时返回空数组。</p>
 * @method string getNonShareableReason() 获取<p>不能共享原因。仅当目标账号为单个成员时返回，可共享时为空字符串；不可共享时取值与 ModifyShareQuota 接口的剔除原因一致：<br>SELF：目标账号为操作者自身<br>SELF_BOUGHT：目标账号已自行购买该模块配额<br>SHARED_BY_OTHER：目标账号已被其他账号共享该模块配额<br>NO_ORDER：操作者无该模块有效订单<br>目标账号为多个成员时恒为空字符串，可共享账号请通过 ShareableAppIDList 判断。</p>
 * @method void setNonShareableReason(string $NonShareableReason) 设置<p>不能共享原因。仅当目标账号为单个成员时返回，可共享时为空字符串；不可共享时取值与 ModifyShareQuota 接口的剔除原因一致：<br>SELF：目标账号为操作者自身<br>SELF_BOUGHT：目标账号已自行购买该模块配额<br>SHARED_BY_OTHER：目标账号已被其他账号共享该模块配额<br>NO_ORDER：操作者无该模块有效订单<br>目标账号为多个成员时恒为空字符串，可共享账号请通过 ShareableAppIDList 判断。</p>
 */
class ShareQuotaModuleInfo extends AbstractModel
{
    /**
     * @var string <p>计费模块<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描</p>
     */
    public $Module;

    /**
     * @var boolean <p>该模块是否有有效订单。true 表示有有效订单、可共享，false 表示无有效订单、不可共享。</p>
     */
    public $HasOrder;

    /**
     * @var array <p>该模块当前已共享的账号 AppID 列表。最多为组织成员数，不支持重复；无有效订单时返回空数组。</p>
     */
    public $SharedAppIDList;

    /**
     * @var array <p>该模块可共享给目标账号集合的 AppID 列表。最多为组织成员数，已排除操作者自身、已自行购买该模块配额的账号、已被其他账号共享该模块配额的账号；操作者无有效订单时返回空数组。</p>
     */
    public $ShareableAppIDList;

    /**
     * @var string <p>不能共享原因。仅当目标账号为单个成员时返回，可共享时为空字符串；不可共享时取值与 ModifyShareQuota 接口的剔除原因一致：<br>SELF：目标账号为操作者自身<br>SELF_BOUGHT：目标账号已自行购买该模块配额<br>SHARED_BY_OTHER：目标账号已被其他账号共享该模块配额<br>NO_ORDER：操作者无该模块有效订单<br>目标账号为多个成员时恒为空字符串，可共享账号请通过 ShareableAppIDList 判断。</p>
     */
    public $NonShareableReason;

    /**
     * @param string $Module <p>计费模块<br>枚举值：<br>AKSK：云API异常监测<br>DNS：DNS威胁监测<br>SDL：日志分析<br>DSPM：数据安全态势管理<br>CSPM：云安全态势管理<br>CWP：主机安全<br>IMAGE_SCAN：容器镜像扫描<br>CONTAINER：容器安全<br>NET_SCAN：网络漏洞扫描</p>
     * @param boolean $HasOrder <p>该模块是否有有效订单。true 表示有有效订单、可共享，false 表示无有效订单、不可共享。</p>
     * @param array $SharedAppIDList <p>该模块当前已共享的账号 AppID 列表。最多为组织成员数，不支持重复；无有效订单时返回空数组。</p>
     * @param array $ShareableAppIDList <p>该模块可共享给目标账号集合的 AppID 列表。最多为组织成员数，已排除操作者自身、已自行购买该模块配额的账号、已被其他账号共享该模块配额的账号；操作者无有效订单时返回空数组。</p>
     * @param string $NonShareableReason <p>不能共享原因。仅当目标账号为单个成员时返回，可共享时为空字符串；不可共享时取值与 ModifyShareQuota 接口的剔除原因一致：<br>SELF：目标账号为操作者自身<br>SELF_BOUGHT：目标账号已自行购买该模块配额<br>SHARED_BY_OTHER：目标账号已被其他账号共享该模块配额<br>NO_ORDER：操作者无该模块有效订单<br>目标账号为多个成员时恒为空字符串，可共享账号请通过 ShareableAppIDList 判断。</p>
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

        if (array_key_exists("HasOrder",$param) and $param["HasOrder"] !== null) {
            $this->HasOrder = $param["HasOrder"];
        }

        if (array_key_exists("SharedAppIDList",$param) and $param["SharedAppIDList"] !== null) {
            $this->SharedAppIDList = $param["SharedAppIDList"];
        }

        if (array_key_exists("ShareableAppIDList",$param) and $param["ShareableAppIDList"] !== null) {
            $this->ShareableAppIDList = $param["ShareableAppIDList"];
        }

        if (array_key_exists("NonShareableReason",$param) and $param["NonShareableReason"] !== null) {
            $this->NonShareableReason = $param["NonShareableReason"];
        }
    }
}
