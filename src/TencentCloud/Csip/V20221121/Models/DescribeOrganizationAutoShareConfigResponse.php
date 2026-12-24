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
 * DescribeOrganizationAutoShareConfig返回参数结构体
 *
 * @method boolean getEnabled() 获取自动共享开关。true 表示已开启自动共享，false 表示未开启。未保存过配置时返回 false。
 * @method void setEnabled(boolean $Enabled) 设置自动共享开关。true 表示已开启自动共享，false 表示未开启。未保存过配置时返回 false。
 * @method integer getOwnerAppID() 获取作为共享来源的订单账号 AppID。未保存过配置时返回当前账号的 AppID。
 * @method void setOwnerAppID(integer $OwnerAppID) 设置作为共享来源的订单账号 AppID。未保存过配置时返回当前账号的 AppID。
 * @method string getOwnerInvalidReason() 获取已保存的订单账号失效原因，空字符串表示正常或未保存过配置。
枚举值：
OWNER_LEFT_ORGANIZATION：订单账号已退出集团
OWNER_NOT_ADMIN：订单账号仍在集团内但不再是管理员或委派管理员
补充说明：失效期间自动共享暂停执行，原配置照常回显，需重新选择订单账号后保存。
 * @method void setOwnerInvalidReason(string $OwnerInvalidReason) 设置已保存的订单账号失效原因，空字符串表示正常或未保存过配置。
枚举值：
OWNER_LEFT_ORGANIZATION：订单账号已退出集团
OWNER_NOT_ADMIN：订单账号仍在集团内但不再是管理员或委派管理员
补充说明：失效期间自动共享暂停执行，原配置照常回显，需重新选择订单账号后保存。
 * @method boolean getOwnerManageAllMembers() 获取订单账号是否可管理全部集团成员。true 表示可管理全部成员，false 表示订单账号仅管理部分成员或已失效。
补充说明：OwnerInvalidReason 为空且本字段为 false 时，订单账号仅管理部分成员，自动共享仍按其管理范围执行，但再次保存前需重新选择可管理全部集团成员的订单账号。
 * @method void setOwnerManageAllMembers(boolean $OwnerManageAllMembers) 设置订单账号是否可管理全部集团成员。true 表示可管理全部成员，false 表示订单账号仅管理部分成员或已失效。
补充说明：OwnerInvalidReason 为空且本字段为 false 时，订单账号仅管理部分成员，自动共享仍按其管理范围执行，但再次保存前需重新选择可管理全部集团成员的订单账号。
 * @method string getAccountScope() 获取自动共享的账号范围
枚举值：
ALL：全部集团账号
ADMIN：管理员和委派管理员
补充说明：未保存过配置时返回空字符串。
 * @method void setAccountScope(string $AccountScope) 设置自动共享的账号范围
枚举值：
ALL：全部集团账号
ADMIN：管理员和委派管理员
补充说明：未保存过配置时返回空字符串。
 * @method array getModuleList() 获取统一共享计费模块的自动共享配置，按模块枚举值升序返回，共 8 个，不包含 COS 审计。Enabled 区分该模块是否已开启自动共享。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
 * @method void setModuleList(array $ModuleList) 设置统一共享计费模块的自动共享配置，按模块枚举值升序返回，共 8 个，不包含 COS 审计。Enabled 区分该模块是否已开启自动共享。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
 * @method array getOwnerAccountList() 获取可作为共享来源订单账号的账号信息列表，取当前集团管理员和委派管理员中，当前账号自身或其管理范围内的账号。仅管理部分成员的委派管理员同样返回，通过 ManageAllMembers 区分，该类账号不能作为订单账号保存。已保存的订单账号不在列表中时，需从列表中重新选择订单账号后保存。
 * @method void setOwnerAccountList(array $OwnerAccountList) 设置可作为共享来源订单账号的账号信息列表，取当前集团管理员和委派管理员中，当前账号自身或其管理范围内的账号。仅管理部分成员的委派管理员同样返回，通过 ManageAllMembers 区分，该类账号不能作为订单账号保存。已保存的订单账号不在列表中时，需从列表中重新选择订单账号后保存。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeOrganizationAutoShareConfigResponse extends AbstractModel
{
    /**
     * @var boolean 自动共享开关。true 表示已开启自动共享，false 表示未开启。未保存过配置时返回 false。
     */
    public $Enabled;

    /**
     * @var integer 作为共享来源的订单账号 AppID。未保存过配置时返回当前账号的 AppID。
     */
    public $OwnerAppID;

    /**
     * @var string 已保存的订单账号失效原因，空字符串表示正常或未保存过配置。
枚举值：
OWNER_LEFT_ORGANIZATION：订单账号已退出集团
OWNER_NOT_ADMIN：订单账号仍在集团内但不再是管理员或委派管理员
补充说明：失效期间自动共享暂停执行，原配置照常回显，需重新选择订单账号后保存。
     */
    public $OwnerInvalidReason;

    /**
     * @var boolean 订单账号是否可管理全部集团成员。true 表示可管理全部成员，false 表示订单账号仅管理部分成员或已失效。
补充说明：OwnerInvalidReason 为空且本字段为 false 时，订单账号仅管理部分成员，自动共享仍按其管理范围执行，但再次保存前需重新选择可管理全部集团成员的订单账号。
     */
    public $OwnerManageAllMembers;

    /**
     * @var string 自动共享的账号范围
枚举值：
ALL：全部集团账号
ADMIN：管理员和委派管理员
补充说明：未保存过配置时返回空字符串。
     */
    public $AccountScope;

    /**
     * @var array 统一共享计费模块的自动共享配置，按模块枚举值升序返回，共 8 个，不包含 COS 审计。Enabled 区分该模块是否已开启自动共享。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
     */
    public $ModuleList;

    /**
     * @var array 可作为共享来源订单账号的账号信息列表，取当前集团管理员和委派管理员中，当前账号自身或其管理范围内的账号。仅管理部分成员的委派管理员同样返回，通过 ManageAllMembers 区分，该类账号不能作为订单账号保存。已保存的订单账号不在列表中时，需从列表中重新选择订单账号后保存。
     */
    public $OwnerAccountList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param boolean $Enabled 自动共享开关。true 表示已开启自动共享，false 表示未开启。未保存过配置时返回 false。
     * @param integer $OwnerAppID 作为共享来源的订单账号 AppID。未保存过配置时返回当前账号的 AppID。
     * @param string $OwnerInvalidReason 已保存的订单账号失效原因，空字符串表示正常或未保存过配置。
枚举值：
OWNER_LEFT_ORGANIZATION：订单账号已退出集团
OWNER_NOT_ADMIN：订单账号仍在集团内但不再是管理员或委派管理员
补充说明：失效期间自动共享暂停执行，原配置照常回显，需重新选择订单账号后保存。
     * @param boolean $OwnerManageAllMembers 订单账号是否可管理全部集团成员。true 表示可管理全部成员，false 表示订单账号仅管理部分成员或已失效。
补充说明：OwnerInvalidReason 为空且本字段为 false 时，订单账号仅管理部分成员，自动共享仍按其管理范围执行，但再次保存前需重新选择可管理全部集团成员的订单账号。
     * @param string $AccountScope 自动共享的账号范围
枚举值：
ALL：全部集团账号
ADMIN：管理员和委派管理员
补充说明：未保存过配置时返回空字符串。
     * @param array $ModuleList 统一共享计费模块的自动共享配置，按模块枚举值升序返回，共 8 个，不包含 COS 审计。Enabled 区分该模块是否已开启自动共享。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
     * @param array $OwnerAccountList 可作为共享来源订单账号的账号信息列表，取当前集团管理员和委派管理员中，当前账号自身或其管理范围内的账号。仅管理部分成员的委派管理员同样返回，通过 ManageAllMembers 区分，该类账号不能作为订单账号保存。已保存的订单账号不在列表中时，需从列表中重新选择订单账号后保存。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("OwnerInvalidReason",$param) and $param["OwnerInvalidReason"] !== null) {
            $this->OwnerInvalidReason = $param["OwnerInvalidReason"];
        }

        if (array_key_exists("OwnerManageAllMembers",$param) and $param["OwnerManageAllMembers"] !== null) {
            $this->OwnerManageAllMembers = $param["OwnerManageAllMembers"];
        }

        if (array_key_exists("AccountScope",$param) and $param["AccountScope"] !== null) {
            $this->AccountScope = $param["AccountScope"];
        }

        if (array_key_exists("ModuleList",$param) and $param["ModuleList"] !== null) {
            $this->ModuleList = [];
            foreach ($param["ModuleList"] as $key => $value){
                $obj = new AutoShareModule();
                $obj->deserialize($value);
                array_push($this->ModuleList, $obj);
            }
        }

        if (array_key_exists("OwnerAccountList",$param) and $param["OwnerAccountList"] !== null) {
            $this->OwnerAccountList = [];
            foreach ($param["OwnerAccountList"] as $key => $value){
                $obj = new AutoShareOwnerAccount();
                $obj->deserialize($value);
                array_push($this->OwnerAccountList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
