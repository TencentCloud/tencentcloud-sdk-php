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
 * DescribeLogAnalysisPayInfo返回参数结构体
 *
 * @method integer getAppID() 获取<p>订单所属租户 AppID</p>
 * @method void setAppID(integer $AppID) 设置<p>订单所属租户 AppID</p>
 * @method string getUin() 获取<p>账号ID</p>
 * @method void setUin(string $Uin) 设置<p>账号ID</p>
 * @method string getNickName() 获取<p>账号昵称</p>
 * @method void setNickName(string $NickName) 设置<p>账号昵称</p>
 * @method integer getLogIngestion() 获取<p>可用日志采集量(GB)</p>
 * @method void setLogIngestion(integer $LogIngestion) 设置<p>可用日志采集量(GB)</p>
 * @method integer getLogStorage() 获取<p>可用日志存储量(GB)，付费与赠送合并口径</p>
 * @method void setLogStorage(integer $LogStorage) 设置<p>可用日志存储量(GB)，付费与赠送合并口径</p>
 * @method float getUsedLogStorage() 获取<p>已使用量(GB)</p>
 * @method void setUsedLogStorage(float $UsedLogStorage) 设置<p>已使用量(GB)</p>
 * @method string getBeginTime() 获取<p>服务生效时间</p>
 * @method void setBeginTime(string $BeginTime) 设置<p>服务生效时间</p>
 * @method string getEndTime() 获取<p>服务可用至，付费与赠送取到期更晚的一侧</p>
 * @method void setEndTime(string $EndTime) 设置<p>服务可用至，付费与赠送取到期更晚的一侧</p>
 * @method string getTimeNow() 获取<p>服务器当前时间</p>
 * @method void setTimeNow(string $TimeNow) 设置<p>服务器当前时间</p>
 * @method integer getIsSelfBuy() 获取<p>是否有付费订单，枚举值：1 自购、2 非自购、3 其他自购</p>
 * @method void setIsSelfBuy(integer $IsSelfBuy) 设置<p>是否有付费订单，枚举值：1 自购、2 非自购、3 其他自购</p>
 * @method integer getIsShareToOther() 获取<p>是否共享给其它账号，枚举值：1 共享、2 非共享、3 其他共享</p>
 * @method void setIsShareToOther(integer $IsShareToOther) 设置<p>是否共享给其它账号，枚举值：1 共享、2 非共享、3 其他共享</p>
 * @method string getBetaEndTime() 获取<p>公测结束时间</p>
 * @method void setBetaEndTime(string $BetaEndTime) 设置<p>公测结束时间</p>
 * @method array getItems() 获取<p>权益明细，付费与赠送各一条</p>
 * @method void setItems(array $Items) 设置<p>权益明细，付费与赠送各一条</p>
 * @method integer getOrderStatus() 获取<p>订单状态</p><p>枚举值：</p><ul><li>2： 隔离</li><li>1： 正常</li><li>3： 销毁</li></ul>
 * @method void setOrderStatus(integer $OrderStatus) 设置<p>订单状态</p><p>枚举值：</p><ul><li>2： 隔离</li><li>1： 正常</li><li>3： 销毁</li></ul>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisPayInfoResponse extends AbstractModel
{
    /**
     * @var integer <p>订单所属租户 AppID</p>
     */
    public $AppID;

    /**
     * @var string <p>账号ID</p>
     */
    public $Uin;

    /**
     * @var string <p>账号昵称</p>
     */
    public $NickName;

    /**
     * @var integer <p>可用日志采集量(GB)</p>
     */
    public $LogIngestion;

    /**
     * @var integer <p>可用日志存储量(GB)，付费与赠送合并口径</p>
     */
    public $LogStorage;

    /**
     * @var float <p>已使用量(GB)</p>
     */
    public $UsedLogStorage;

    /**
     * @var string <p>服务生效时间</p>
     */
    public $BeginTime;

    /**
     * @var string <p>服务可用至，付费与赠送取到期更晚的一侧</p>
     */
    public $EndTime;

    /**
     * @var string <p>服务器当前时间</p>
     */
    public $TimeNow;

    /**
     * @var integer <p>是否有付费订单，枚举值：1 自购、2 非自购、3 其他自购</p>
     */
    public $IsSelfBuy;

    /**
     * @var integer <p>是否共享给其它账号，枚举值：1 共享、2 非共享、3 其他共享</p>
     */
    public $IsShareToOther;

    /**
     * @var string <p>公测结束时间</p>
     */
    public $BetaEndTime;

    /**
     * @var array <p>权益明细，付费与赠送各一条</p>
     */
    public $Items;

    /**
     * @var integer <p>订单状态</p><p>枚举值：</p><ul><li>2： 隔离</li><li>1： 正常</li><li>3： 销毁</li></ul>
     */
    public $OrderStatus;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $AppID <p>订单所属租户 AppID</p>
     * @param string $Uin <p>账号ID</p>
     * @param string $NickName <p>账号昵称</p>
     * @param integer $LogIngestion <p>可用日志采集量(GB)</p>
     * @param integer $LogStorage <p>可用日志存储量(GB)，付费与赠送合并口径</p>
     * @param float $UsedLogStorage <p>已使用量(GB)</p>
     * @param string $BeginTime <p>服务生效时间</p>
     * @param string $EndTime <p>服务可用至，付费与赠送取到期更晚的一侧</p>
     * @param string $TimeNow <p>服务器当前时间</p>
     * @param integer $IsSelfBuy <p>是否有付费订单，枚举值：1 自购、2 非自购、3 其他自购</p>
     * @param integer $IsShareToOther <p>是否共享给其它账号，枚举值：1 共享、2 非共享、3 其他共享</p>
     * @param string $BetaEndTime <p>公测结束时间</p>
     * @param array $Items <p>权益明细，付费与赠送各一条</p>
     * @param integer $OrderStatus <p>订单状态</p><p>枚举值：</p><ul><li>2： 隔离</li><li>1： 正常</li><li>3： 销毁</li></ul>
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
        if (array_key_exists("AppID",$param) and $param["AppID"] !== null) {
            $this->AppID = $param["AppID"];
        }

        if (array_key_exists("Uin",$param) and $param["Uin"] !== null) {
            $this->Uin = $param["Uin"];
        }

        if (array_key_exists("NickName",$param) and $param["NickName"] !== null) {
            $this->NickName = $param["NickName"];
        }

        if (array_key_exists("LogIngestion",$param) and $param["LogIngestion"] !== null) {
            $this->LogIngestion = $param["LogIngestion"];
        }

        if (array_key_exists("LogStorage",$param) and $param["LogStorage"] !== null) {
            $this->LogStorage = $param["LogStorage"];
        }

        if (array_key_exists("UsedLogStorage",$param) and $param["UsedLogStorage"] !== null) {
            $this->UsedLogStorage = $param["UsedLogStorage"];
        }

        if (array_key_exists("BeginTime",$param) and $param["BeginTime"] !== null) {
            $this->BeginTime = $param["BeginTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("TimeNow",$param) and $param["TimeNow"] !== null) {
            $this->TimeNow = $param["TimeNow"];
        }

        if (array_key_exists("IsSelfBuy",$param) and $param["IsSelfBuy"] !== null) {
            $this->IsSelfBuy = $param["IsSelfBuy"];
        }

        if (array_key_exists("IsShareToOther",$param) and $param["IsShareToOther"] !== null) {
            $this->IsShareToOther = $param["IsShareToOther"];
        }

        if (array_key_exists("BetaEndTime",$param) and $param["BetaEndTime"] !== null) {
            $this->BetaEndTime = $param["BetaEndTime"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new LogAnalysisPayItem();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }

        if (array_key_exists("OrderStatus",$param) and $param["OrderStatus"] !== null) {
            $this->OrderStatus = $param["OrderStatus"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
