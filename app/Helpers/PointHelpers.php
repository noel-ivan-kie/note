<?php
namespace App\Helpers;

use App\Models\point;
use App\Models\notation;
use Carbon\Carbon;
use Termwind\Components\Dd;

class PointHelpers
{
    /*  public static function pointsRestants($userId)
      {
          $pointsMax = Note::get('cle', 5);

          $pointsDejaDonnes = Notation::where('donneur_id', $userId)
              ->whereDate('created_at', Carbon::today())
              ->sum('points_donnees');

          return max(0, $pointsMax - $pointsDejaDonnes);
      }

      public static function pointsRecus($userId)
      {
          return Notation::where('receveur_id', $userId)
              ->whereDate('created_at', Carbon::today())
              ->sum('points_donnes');
      }*/


    //note par defaut chaque jour
    public static function defaultPoint()
    {
        return (int) (Point::value('point') ?? 5);


    }

    //point donnees par un user
    public static function pointDonneToday(int $userId): int
    {
        return (int) 
            notation::where('donneur_id', $userId)
                ->whereDate('created_at', Carbon::today())
                ->sum('points_donnees');
    }

    //point recus par un user
    public static function pointRecuToday(int $userId): int
    {
        $n = notation::where('receveur_id', $userId)
            ->whereDate('created_at', Carbon::today())
            ->sum('points_donnees');
        //dd($n);
        return (int) $n;
    }

    //points restant qu'un users peux encore données
    public static function pointRestantToday(int $userId)
    {
        $notes = self::defaultPoint();
        $attribuet = self::pointDonneToday($userId);
        //dd($notes);
        $max = max(0, $notes - $attribuet);
        //dd($max);
        return $max;

    }

    //points totaux
    public static function pointTotal(int $userId): int
    {

        $t = notation::where('receveur_id', $userId)
            ->sum('points_donnees');
        return (int) $t;
    }

}
