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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 设备网络状态信息
 *
 * @method integer getType() 获取<p>网络类型：<br>0:数据<br>1:Wi-Fi<br>2:有线</p>
 * @method void setType(integer $Type) 设置<p>网络类型：<br>0:数据<br>1:Wi-Fi<br>2:有线</p>
 * @method boolean getDataEnable() 获取<p>启用/禁用</p>
 * @method void setDataEnable(boolean $DataEnable) 设置<p>启用/禁用</p>
 * @method string getUploadLimit() 获取<p>上行限速，单位bps</p>
 * @method void setUploadLimit(string $UploadLimit) 设置<p>上行限速，单位bps</p>
 * @method string getDownloadLimit() 获取<p>下行限速，单位bps</p>
 * @method void setDownloadLimit(string $DownloadLimit) 设置<p>下行限速，单位bps</p>
 * @method integer getDataRx() 获取<p>接收实时速率</p><p>单位：bps</p>
 * @method void setDataRx(integer $DataRx) 设置<p>接收实时速率</p><p>单位：bps</p>
 * @method integer getDataTx() 获取<p>发送实时速率</p><p>单位：bps</p>
 * @method void setDataTx(integer $DataTx) 设置<p>发送实时速率</p><p>单位：bps</p>
 * @method integer getVendor() 获取<p>运营商类型：<br>1: 中国移动；<br>2: 中国电信;<br>3: 中国联通</p>
 * @method void setVendor(integer $Vendor) 设置<p>运营商类型：<br>1: 中国移动；<br>2: 中国电信;<br>3: 中国联通</p>
 * @method integer getState() 获取<p>连接状态：<br>0:无连接<br>1:连接中<br>2:已连接</p>
 * @method void setState(integer $State) 设置<p>连接状态：<br>0:无连接<br>1:连接中<br>2:已连接</p>
 * @method string getPublicIp() 获取<p>公网IP</p>
 * @method void setPublicIp(string $PublicIp) 设置<p>公网IP</p>
 * @method integer getSignalStrength() 获取<p>信号强度/单位：dbm</p>
 * @method void setSignalStrength(integer $SignalStrength) 设置<p>信号强度/单位：dbm</p>
 * @method integer getRat() 获取<p>数据网络类型：<br>-1 ：无效值<br>2：2G<br>3：3G<br>4：4G<br>5：5G</p>
 * @method void setRat(integer $Rat) 设置<p>数据网络类型：<br>-1 ：无效值<br>2：2G<br>3：3G<br>4：4G<br>5：5G</p>
 * @method string getNetInfoName() 获取<p>网卡名</p>
 * @method void setNetInfoName(string $NetInfoName) 设置<p>网卡名</p>
 * @method float getDownRate() 获取<p>下行实时速率（浮点数类型代替上一版本DataRx的整型）</p><p>单位：bps</p>
 * @method void setDownRate(float $DownRate) 设置<p>下行实时速率（浮点数类型代替上一版本DataRx的整型）</p><p>单位：bps</p>
 * @method float getUpRate() 获取<p>上行实时速率（浮点数类型代替上一版本TxRate的整型）</p><p>单位：bps</p>
 * @method void setUpRate(float $UpRate) 设置<p>上行实时速率（浮点数类型代替上一版本TxRate的整型）</p><p>单位：bps</p>
 */
class DeviceNetInfo extends AbstractModel
{
    /**
     * @var integer <p>网络类型：<br>0:数据<br>1:Wi-Fi<br>2:有线</p>
     */
    public $Type;

    /**
     * @var boolean <p>启用/禁用</p>
     */
    public $DataEnable;

    /**
     * @var string <p>上行限速，单位bps</p>
     */
    public $UploadLimit;

    /**
     * @var string <p>下行限速，单位bps</p>
     */
    public $DownloadLimit;

    /**
     * @var integer <p>接收实时速率</p><p>单位：bps</p>
     */
    public $DataRx;

    /**
     * @var integer <p>发送实时速率</p><p>单位：bps</p>
     */
    public $DataTx;

    /**
     * @var integer <p>运营商类型：<br>1: 中国移动；<br>2: 中国电信;<br>3: 中国联通</p>
     */
    public $Vendor;

    /**
     * @var integer <p>连接状态：<br>0:无连接<br>1:连接中<br>2:已连接</p>
     */
    public $State;

    /**
     * @var string <p>公网IP</p>
     */
    public $PublicIp;

    /**
     * @var integer <p>信号强度/单位：dbm</p>
     */
    public $SignalStrength;

    /**
     * @var integer <p>数据网络类型：<br>-1 ：无效值<br>2：2G<br>3：3G<br>4：4G<br>5：5G</p>
     */
    public $Rat;

    /**
     * @var string <p>网卡名</p>
     */
    public $NetInfoName;

    /**
     * @var float <p>下行实时速率（浮点数类型代替上一版本DataRx的整型）</p><p>单位：bps</p>
     */
    public $DownRate;

    /**
     * @var float <p>上行实时速率（浮点数类型代替上一版本TxRate的整型）</p><p>单位：bps</p>
     */
    public $UpRate;

    /**
     * @param integer $Type <p>网络类型：<br>0:数据<br>1:Wi-Fi<br>2:有线</p>
     * @param boolean $DataEnable <p>启用/禁用</p>
     * @param string $UploadLimit <p>上行限速，单位bps</p>
     * @param string $DownloadLimit <p>下行限速，单位bps</p>
     * @param integer $DataRx <p>接收实时速率</p><p>单位：bps</p>
     * @param integer $DataTx <p>发送实时速率</p><p>单位：bps</p>
     * @param integer $Vendor <p>运营商类型：<br>1: 中国移动；<br>2: 中国电信;<br>3: 中国联通</p>
     * @param integer $State <p>连接状态：<br>0:无连接<br>1:连接中<br>2:已连接</p>
     * @param string $PublicIp <p>公网IP</p>
     * @param integer $SignalStrength <p>信号强度/单位：dbm</p>
     * @param integer $Rat <p>数据网络类型：<br>-1 ：无效值<br>2：2G<br>3：3G<br>4：4G<br>5：5G</p>
     * @param string $NetInfoName <p>网卡名</p>
     * @param float $DownRate <p>下行实时速率（浮点数类型代替上一版本DataRx的整型）</p><p>单位：bps</p>
     * @param float $UpRate <p>上行实时速率（浮点数类型代替上一版本TxRate的整型）</p><p>单位：bps</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("DataEnable",$param) and $param["DataEnable"] !== null) {
            $this->DataEnable = $param["DataEnable"];
        }

        if (array_key_exists("UploadLimit",$param) and $param["UploadLimit"] !== null) {
            $this->UploadLimit = $param["UploadLimit"];
        }

        if (array_key_exists("DownloadLimit",$param) and $param["DownloadLimit"] !== null) {
            $this->DownloadLimit = $param["DownloadLimit"];
        }

        if (array_key_exists("DataRx",$param) and $param["DataRx"] !== null) {
            $this->DataRx = $param["DataRx"];
        }

        if (array_key_exists("DataTx",$param) and $param["DataTx"] !== null) {
            $this->DataTx = $param["DataTx"];
        }

        if (array_key_exists("Vendor",$param) and $param["Vendor"] !== null) {
            $this->Vendor = $param["Vendor"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("PublicIp",$param) and $param["PublicIp"] !== null) {
            $this->PublicIp = $param["PublicIp"];
        }

        if (array_key_exists("SignalStrength",$param) and $param["SignalStrength"] !== null) {
            $this->SignalStrength = $param["SignalStrength"];
        }

        if (array_key_exists("Rat",$param) and $param["Rat"] !== null) {
            $this->Rat = $param["Rat"];
        }

        if (array_key_exists("NetInfoName",$param) and $param["NetInfoName"] !== null) {
            $this->NetInfoName = $param["NetInfoName"];
        }

        if (array_key_exists("DownRate",$param) and $param["DownRate"] !== null) {
            $this->DownRate = $param["DownRate"];
        }

        if (array_key_exists("UpRate",$param) and $param["UpRate"] !== null) {
            $this->UpRate = $param["UpRate"];
        }
    }
}
